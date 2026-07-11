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

        // Total approved SKS
        $totalSks = PengajuanKonversi::whereHas('kegiatanMbkm', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })
            ->where('status_approval', 'approved')
            ->join('mata_kuliah', 'pengajuan_konversi.mata_kuliah_id', '=', 'mata_kuliah.id')
            ->sum('mata_kuliah.sks');

        // Latest kegiatan status
        $latestKegiatan = KegiatanMbkm::where('user_id', $user->id)
            ->latest()
            ->first();

        // AI recommendations (latest pending pengajuan)
        $recommendations = PengajuanKonversi::whereHas('kegiatanMbkm', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })
            ->with('mataKuliah')
            ->orderByDesc('ai_similarity_score')
            ->take(5)
            ->get();

        return view('dashboards.mahasiswa', compact('user', 'totalSks', 'latestKegiatan', 'recommendations'));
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

        // Pending submissions with student info
        $pendingSubmissions = KegiatanMbkm::where('status', 'submitted')
            ->with(['user', 'pengajuanKonversi' => function ($query) {
                $query->where('status_approval', 'pending');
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
