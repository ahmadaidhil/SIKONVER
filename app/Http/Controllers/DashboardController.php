<?php

namespace App\Http\Controllers;

use App\Models\KegiatanMbkm;
use App\Models\MataKuliah;
use App\Models\PengajuanKonversi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Redirect to role-specific dashboard.
     */
    public function index()
    {
        $user = Auth::user();

        return match ($user->role) {
            'admin'     => redirect()->route('admin.dashboard'),
            'kaprodi'   => redirect()->route('kaprodi.dashboard'),
            'mahasiswa' => redirect()->route('mahasiswa.dashboard'),
            default     => redirect('/login'),
        };
    }

    /**
     * Mahasiswa Dashboard.
     */
    public function mahasiswa()
    {
        $user = Auth::user();

        // Get all kegiatan for this user
        $kegiatanIds = KegiatanMbkm::where('user_id', $user->id)->pluck('id');

        // Total approved SKS — use subquery to avoid duplicate sum from join
        $approvedPengajuan = PengajuanKonversi::whereIn('kegiatan_mbkm_id', $kegiatanIds)
            ->where('status_approval', 'approved')
            ->with('mataKuliah')
            ->get();

        $totalSks = $approvedPengajuan->sum(fn($p) => $p->mataKuliah->sks ?? 0);

        // Latest kegiatan
        $latestKegiatan = KegiatanMbkm::where('user_id', $user->id)
            ->latest()
            ->first();

        // Compute real status from pengajuan records
        $allPengajuan = PengajuanKonversi::whereIn('kegiatan_mbkm_id', $kegiatanIds)->get();
        $statusInfo = [
            'total'    => $allPengajuan->count(),
            'pending'  => $allPengajuan->where('status_approval', 'pending')->count(),
            'approved' => $allPengajuan->where('status_approval', 'approved')->count(),
            'rejected' => $allPengajuan->where('status_approval', 'rejected')->count(),
        ];

        // AI recommendations (all pengajuan for this user)
        $recommendations = PengajuanKonversi::whereIn('kegiatan_mbkm_id', $kegiatanIds)
            ->with(['mataKuliah', 'kegiatanMbkm'])
            ->orderByDesc('ai_similarity_score')
            ->take(5)
            ->get();

        return view('dashboards.mahasiswa', compact('user', 'totalSks', 'latestKegiatan', 'recommendations', 'statusInfo'));
    }

    /**
     * Kaprodi Dashboard.
     */
    public function kaprodi()
    {
        $user = Auth::user();

        $pendingCount = PengajuanKonversi::where('status_approval', 'pending')->count();
        $approvedCount = PengajuanKonversi::where('status_approval', 'approved')->count();
        $rejectedCount = PengajuanKonversi::where('status_approval', 'rejected')
            ->whereMonth('updated_at', now()->month)
            ->count();
        $totalMahasiswa = User::where('role', 'mahasiswa')->count();

        // Pending submissions: only kegiatan that HAVE at least one pending pengajuan
        $pendingSubmissions = KegiatanMbkm::whereHas('pengajuanKonversi', function ($q) {
                $q->where('status_approval', 'pending');
            })
            ->with(['user', 'pengajuanKonversi' => function ($query) {
                $query->where('status_approval', 'pending')->with('mataKuliah');
            }])
            ->latest()
            ->take(10)
            ->get();

        return view('dashboards.kaprodi', compact(
            'user', 'pendingCount', 'approvedCount', 'rejectedCount',
            'totalMahasiswa', 'pendingSubmissions'
        ));
    }

    /**
     * Kaprodi — All Submissions page.
     */
    public function kaprodiAll()
    {
        $user = Auth::user();

        $allKegiatan = KegiatanMbkm::with(['user', 'pengajuanKonversi.mataKuliah'])
            ->latest()
            ->get();

        return view('dashboards.kaprodi-all', compact('user', 'allKegiatan'));
    }

    /**
     * Admin Dashboard.
     */
    public function admin()
    {
        $user = Auth::user();

        $totalMahasiswa = User::where('role', 'mahasiswa')->count();
        $totalKaprodi = User::where('role', 'kaprodi')->count();
        $totalMataKuliah = MataKuliah::count();

        $mataKuliahList = MataKuliah::orderBy('kode_mk')->paginate(10);

        return view('dashboards.admin', compact(
            'user', 'totalMahasiswa', 'totalKaprodi', 'totalMataKuliah', 'mataKuliahList'
        ));
    }
}
