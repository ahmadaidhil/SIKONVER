<?php

namespace App\Http\Controllers\Kaprodi;

use App\Http\Controllers\Controller;
use App\Models\KegiatanMbkm;
use App\Models\PengajuanKonversi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReviewController extends Controller
{
    /**
     * Show the detail review page for a specific Kegiatan MBKM.
     */
    public function show(KegiatanMbkm $kegiatan)
    {
        $kegiatan->load(['user', 'pengajuanKonversi.mataKuliah']);

        return view('dashboards.kaprodi-review', [
            'user' => Auth::user(),
            'kegiatan' => $kegiatan,
            'pengajuanList' => $kegiatan->pengajuanKonversi()->with('mataKuliah')->orderByDesc('ai_similarity_score')->get(),
        ]);
    }

    /**
     * Approve a single PengajuanKonversi record.
     */
    public function approve(Request $request, PengajuanKonversi $pengajuan)
    {
        $request->validate([
            'catatan_kaprodi' => 'nullable|string|max:500',
        ]);

        $pengajuan->update([
            'status_approval' => 'approved',
            'catatan_kaprodi' => $request->catatan_kaprodi ?? 'Disetujui oleh Kaprodi.',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
        ]);

        return back()->with('success', "Mata kuliah \"{$pengajuan->mataKuliah->nama_mk}\" berhasil disetujui.");
    }

    /**
     * Reject a single PengajuanKonversi record.
     */
    public function reject(Request $request, PengajuanKonversi $pengajuan)
    {
        $request->validate([
            'catatan_kaprodi' => 'required|string|max:500',
        ]);

        $pengajuan->update([
            'status_approval' => 'rejected',
            'catatan_kaprodi' => $request->catatan_kaprodi,
            'approved_by' => Auth::id(),
            'approved_at' => now(),
        ]);

        return back()->with('error', "Mata kuliah \"{$pengajuan->mataKuliah->nama_mk}\" ditolak.");
    }

    /**
     * Bulk approve all pending PengajuanKonversi for a Kegiatan.
     */
    public function approveAll(Request $request, KegiatanMbkm $kegiatan)
    {
        DB::transaction(function () use ($kegiatan) {
            $kegiatan->pengajuanKonversi()
                ->where('status_approval', 'pending')
                ->update([
                    'status_approval' => 'approved',
                    'catatan_kaprodi' => 'Disetujui (batch) oleh Kaprodi.',
                    'approved_by' => Auth::id(),
                    'approved_at' => now(),
                ]);
        });

        return redirect()->route('kaprodi.dashboard')->with('success', 'Semua pengajuan untuk kegiatan ini berhasil disetujui.');
    }
}
