@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
    {{-- Hero Banner --}}
    <div class="sk-hero animate-in">
        <div class="hero-label">Dashboard Overview</div>
        <h2>Selamat datang, Administrator Sistem!</h2>
        <p>Kelola data master, pantau aktivitas pengguna, dan buat laporan konversi SKS dengan efisien.</p>
    </div>

    {{-- Stat Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4 animate-in">
            <div class="sk-stat-card">
                <div class="sk-stat-icon primary">
                    <i class="bi bi-people-fill"></i>
                </div>
                <div>
                    <div class="sk-stat-label">Total Mahasiswa Aktif</div>
                    <div class="sk-stat-value">{{ number_format($totalMahasiswa) }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4 animate-in">
            <div class="sk-stat-card">
                <div class="sk-stat-icon warning">
                    <i class="bi bi-person-badge"></i>
                </div>
                <div>
                    <div class="sk-stat-label">Total Kaprodi</div>
                    <div class="sk-stat-value">{{ $totalKaprodi }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4 animate-in">
            <div class="sk-stat-card">
                <div class="sk-stat-icon info">
                    <i class="bi bi-journal-bookmark-fill"></i>
                </div>
                <div>
                    <div class="sk-stat-label">Total Mata Kuliah</div>
                    <div class="sk-stat-value">{{ $totalMataKuliah }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabs --}}
    <div class="sk-card animate-in">
        <ul class="nav sk-tabs mb-4" id="adminTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="masterdata-tab" data-bs-toggle="tab" data-bs-target="#masterdata" type="button" role="tab">
                    Manajemen Data Master
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="users-tab" data-bs-toggle="tab" data-bs-target="#users" type="button" role="tab">
                    Manajemen Pengguna
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="reports-tab" data-bs-toggle="tab" data-bs-target="#reports" type="button" role="tab">
                    Generate Laporan & SK
                </button>
            </li>
        </ul>

        <div class="tab-content" id="adminTabsContent">
            {{-- Tab 1: Master Data --}}
            <div class="tab-pane fade show active" id="masterdata" role="tabpanel">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="sk-card-title mb-0">Data Mata Kuliah & CPL</h5>
                    <button class="btn btn-sk-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addMataKuliahModal">
                        <i class="bi bi-plus-lg me-1"></i> Tambah Data
                    </button>
                </div>

                <div class="table-responsive">
                    <table class="sk-table">
                        <thead>
                            <tr>
                                <th>Kode MK</th>
                                <th>Nama Mata Kuliah</th>
                                <th>SKS</th>
                                <th>Program Studi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($mataKuliahList as $mk)
                                <tr>
                                    <td><span style="font-weight: 600;">{{ $mk->kode_mk }}</span></td>
                                    <td>{{ $mk->nama_mk }}</td>
                                    <td>{{ $mk->sks }}</td>
                                    <td>{{ $mk->program_studi }}</td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <button class="btn btn-sm" style="background: rgba(74, 14, 14, 0.06); color: var(--sk-primary); border: none; width: 32px; height: 32px; border-radius: 8px; display: flex; align-items: center; justify-content: center;" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <button class="btn btn-sm" style="background: rgba(231, 76, 60, 0.06); color: var(--sk-danger); border: none; width: 32px; height: 32px; border-radius: 8px; display: flex; align-items: center; justify-content: center;" title="Hapus">
                                                <i class="bi bi-trash3"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4" style="color: var(--sk-text-muted);">
                                        <i class="bi bi-database" style="font-size: 2rem; opacity: 0.4;"></i>
                                        <p class="mt-2 mb-0">Belum ada data mata kuliah.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($mataKuliahList->hasPages())
                    <div class="d-flex justify-content-center mt-3">
                        {{ $mataKuliahList->links() }}
                    </div>
                @endif
            </div>

            {{-- Tab 2: User Management --}}
            <div class="tab-pane fade" id="users" role="tabpanel">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="sk-card-title mb-0">Manajemen Pengguna</h5>
                    <button class="btn btn-sk-primary btn-sm">
                        <i class="bi bi-person-plus me-1"></i> Tambah Pengguna
                    </button>
                </div>
                <div style="text-align: center; padding: 48px 0; color: var(--sk-text-muted);">
                    <i class="bi bi-people" style="font-size: 3rem; opacity: 0.3;"></i>
                    <p class="mt-2" style="font-size: 0.9rem;">Fitur manajemen pengguna akan segera tersedia.</p>
                </div>
            </div>

            {{-- Tab 3: Reports --}}
            <div class="tab-pane fade" id="reports" role="tabpanel">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="sk-card-title mb-0">Generate Laporan & SK Konversi</h5>
                    <button class="btn btn-sk-primary btn-sm">
                        <i class="bi bi-file-earmark-pdf me-1"></i> Generate SK PDF
                    </button>
                </div>
                <div style="text-align: center; padding: 48px 0; color: var(--sk-text-muted);">
                    <i class="bi bi-file-earmark-bar-graph" style="font-size: 3rem; opacity: 0.3;"></i>
                    <p class="mt-2" style="font-size: 0.9rem;">Fitur generate laporan dan SK akan segera tersedia.</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Add Mata Kuliah Modal --}}
    <div class="modal fade" id="addMataKuliahModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content" style="border: none; border-radius: 14px;">
                <div class="modal-header" style="border-bottom: 1px solid var(--sk-border); padding: 20px 24px;">
                    <h5 class="modal-title" style="font-weight: 700; font-size: 1rem;">Tambah Mata Kuliah Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" style="padding: 24px;">
                    <form>
                        <div class="mb-3">
                            <label class="sk-form-label">Kode MK</label>
                            <input type="text" class="form-control sk-form-control" placeholder="Contoh: CS101">
                        </div>
                        <div class="mb-3">
                            <label class="sk-form-label">Nama Mata Kuliah</label>
                            <input type="text" class="form-control sk-form-control" placeholder="Contoh: Pengantar Ilmu Komputer">
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-6">
                                <label class="sk-form-label">SKS</label>
                                <input type="number" class="form-control sk-form-control" min="1" max="8" placeholder="3">
                            </div>
                            <div class="col-6">
                                <label class="sk-form-label">Program Studi</label>
                                <input type="text" class="form-control sk-form-control" placeholder="Teknik Informatika">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="sk-form-label">Deskripsi CPL</label>
                            <textarea class="form-control sk-form-control" rows="4" placeholder="Tuliskan Capaian Pembelajaran Lulusan..."></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer" style="border-top: 1px solid var(--sk-border); padding: 16px 24px;">
                    <button type="button" class="btn btn-sk-outline btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-sk-primary btn-sm">
                        <i class="bi bi-check-lg me-1"></i> Simpan
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection
