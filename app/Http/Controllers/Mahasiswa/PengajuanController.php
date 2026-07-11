<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\KegiatanMbkm;
use App\Models\MataKuliah;
use App\Models\PengajuanKonversi;
use App\Services\AiSimilarityService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Smalot\PdfParser\Parser;

class PengajuanController extends Controller
{
    protected AiSimilarityService $aiService;

    public function __construct(AiSimilarityService $aiService)
    {
        $this->aiService = $aiService;
    }

    public function index()
    {
        $user = Auth::user();
        
        $pengajuanList = PengajuanKonversi::whereHas('kegiatanMbkm', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->with(['mataKuliah', 'kegiatanMbkm', 'approvedByUser'])
            ->orderByDesc('ai_similarity_score')
            ->get();

        return view('dashboards.mahasiswa-rekomendasi', compact('pengajuanList'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_program' => 'required|string|max:255',
            'posisi' => 'required|string|max:255',
            'nama_mitra' => 'required|string|max:255',
            'jumlah_sks' => 'required|integer|min:1|max:24',
            'deskripsi_kegiatan' => 'required|string',
            'file' => 'required|mimes:pdf|max:5120', // Max 5MB PDF
        ]);

        try {
            DB::beginTransaction();

            $user = Auth::user();

            // 1. Upload File
            $filePath = $request->file('file')->store('pengajuan_mbkm', 'public');

            // 2. Extract Text from PDF
            $pdfParser = new Parser();
            $pdf = $pdfParser->parseFile(storage_path('app/public/' . $filePath));
            $pdfText = $pdf->getText();

            // Combine user description and PDF text for full context
            $fullContext = "Deskripsi Mahasiswa:\n" . $request->deskripsi_kegiatan . "\n\nIsi Dokumen Silabus/Logbook:\n" . $pdfText;

            // Limit text size to avoid exceeding API token limits (e.g. max 15000 chars)
            $fullContext = substr($fullContext, 0, 15000);

            // 3. Save Kegiatan MBKM
            $kegiatan = KegiatanMbkm::create([
                'user_id' => $user->id,
                'nama_program' => $request->nama_program,
                'posisi' => $request->posisi,
                'nama_mitra' => $request->nama_mitra,
                'jumlah_sks' => $request->jumlah_sks,
                'deskripsi_kegiatan' => $request->deskripsi_kegiatan, // Save original short description
                'file_path' => $filePath,
                'status' => 'submitted',
            ]);

            // 4. Get all Mata Kuliah for similarity checking
            $mataKuliahList = MataKuliah::all();

            // 5. Call AI Service to get recommendations
            // We pass the full context (PDF + description) to the AI
            $recommendations = $this->aiService->getRecommendations($fullContext, $mataKuliahList);

            // 6. Save top recommendations to PengajuanKonversi
            // We'll save the top matches that make sense (e.g., top 5)
            $topMatches = array_slice($recommendations, 0, 5);

            foreach ($topMatches as $match) {
                PengajuanKonversi::create([
                    'kegiatan_mbkm_id' => $kegiatan->id,
                    'mata_kuliah_id' => $match['mata_kuliah_id'],
                    'ai_similarity_score' => $match['ai_similarity_score'],
                    'status_approval' => 'pending',
                    // Optional: store reasoning from AI in a field if needed later
                ]);
            }

            DB::commit();

            return redirect()->route('mahasiswa.dashboard')->with('success', 'Pengajuan berhasil dikirim dan sedang dianalisis oleh sistem AI!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error in PengajuanController@store: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Terjadi kesalahan saat memproses pengajuan: ' . $e->getMessage());
        }
    }
}
