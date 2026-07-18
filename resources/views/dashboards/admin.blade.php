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
                    <h5 class="sk-card-title mb-0">Data Mata Kuliah & CPMK</h5>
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
                                <th>RPS</th>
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
                                        @if($mk->file_rps)
                                            <a href="{{ Storage::url($mk->file_rps) }}" target="_blank" class="badge bg-success text-decoration-none">
                                                <i class="bi bi-file-earmark-pdf"></i> Lihat PDF
                                            </a>
                                        @else
                                            <span class="badge bg-secondary">Tidak ada</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <button class="btn btn-sm" style="background: rgba(74, 14, 14, 0.06); color: var(--sk-primary); border: none; width: 32px; height: 32px; border-radius: 8px; display: flex; align-items: center; justify-content: center;" title="Edit" data-bs-toggle="modal" data-bs-target="#editMataKuliahModal{{ $mk->id }}">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            
                                            <button class="btn btn-sm" style="background: rgba(231, 76, 60, 0.06); color: var(--sk-danger); border: none; width: 32px; height: 32px; border-radius: 8px; display: flex; align-items: center; justify-content: center;" title="Hapus" data-bs-toggle="modal" data-bs-target="#deleteMataKuliahModal{{ $mk->id }}">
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
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h5 class="sk-card-title mb-1">Rekapitulasi Data Konversi SKS</h5>
                        <p class="text-muted small mb-0">Laporan data konversi kegiatan MBKM yang telah disetujui.</p>
                    </div>
                    <button class="btn btn-sk-success btn-sm" onclick="alert('Fitur Export PDF dalam pengembangan.')">
                        <i class="bi bi-file-earmark-pdf me-1"></i> Export Laporan (PDF)
                    </button>
                </div>

                <div class="table-responsive">
                    <table class="sk-table">
                        <thead>
                            <tr>
                                <th>Mahasiswa</th>
                                <th>NIM</th>
                                <th>Program MBKM</th>
                                <th>Mata Kuliah Konversi</th>
                                <th>SKS</th>
                                <th>Tgl. Disetujui</th>
                                <th>Status SK</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Data Mockup / Statis -->
                            <tr>
                                <td><span style="font-weight: 600;">Budi Santoso</span></td>
                                <td>19020301</td>
                                <td>Studi Independen - Bangkit</td>
                                <td>Pengantar Ilmu Komputer (CS101)</td>
                                <td>3</td>
                                <td>12 Jul 2026</td>
                                <td><span class="badge bg-success"><i class="bi bi-check-circle me-1"></i> Terbit</span></td>
                            </tr>
                            <tr>
                                <td><span style="font-weight: 600;">Andi Saputra</span></td>
                                <td>19020302</td>
                                <td>Magang Merdeka - Tokopedia</td>
                                <td>Pemrograman Web Lanjut (IF301)</td>
                                <td>3</td>
                                <td>10 Jul 2026</td>
                                <td><span class="badge bg-warning text-dark"><i class="bi bi-hourglass-split me-1"></i> Proses BAAK</span></td>
                            </tr>
                            <tr>
                                <td><span style="font-weight: 600;">Citra Dewi</span></td>
                                <td>19020412</td>
                                <td>Pertukaran Mahasiswa - UGM</td>
                                <td>Struktur Data (MK205)</td>
                                <td>4</td>
                                <td>08 Jul 2026</td>
                                <td><span class="badge bg-success"><i class="bi bi-check-circle me-1"></i> Terbit</span></td>
                            </tr>
                            <tr>
                                <td><span style="font-weight: 600;">Dina Mariana</span></td>
                                <td>19020420</td>
                                <td>Studi Independen - Dicoding</td>
                                <td>Desain Antarmuka Pengguna (IF302)</td>
                                <td>3</td>
                                <td>05 Jul 2026</td>
                                <td><span class="badge bg-success"><i class="bi bi-check-circle me-1"></i> Terbit</span></td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="4" class="text-end">Total SKS Dikonversi:</th>
                                <th colspan="3">13 SKS</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Add Mata Kuliah Modal --}}
    <div class="modal fade" id="addMataKuliahModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content" style="border: none; border-radius: 14px;">
                <form action="{{ route('admin.mata_kuliah.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header" style="border-bottom: 1px solid var(--sk-border); padding: 20px 24px;">
                        <h5 class="modal-title" style="font-weight: 700; font-size: 1rem;">Tambah Mata Kuliah Baru</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body" style="padding: 24px;">
                        <div class="row g-3">
                            <div class="col-md-6 mb-3">
                                <label class="sk-form-label">Kode MK</label>
                                <input type="text" name="kode_mk" class="form-control sk-form-control" placeholder="Contoh: CS101" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="sk-form-label">Nama Mata Kuliah</label>
                                <input type="text" name="nama_mk" class="form-control sk-form-control" placeholder="Contoh: Pengantar Ilmu Komputer" required>
                            </div>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-6">
                                <label class="sk-form-label">SKS</label>
                                <input type="number" name="sks" class="form-control sk-form-control" min="1" max="10" placeholder="3" required>
                            </div>
                            <div class="col-6">
                                <label class="sk-form-label">Program Studi</label>
                                <input type="text" name="program_studi" class="form-control sk-form-control" placeholder="Teknik Informatika" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="sk-form-label">Deskripsi CPMK</label>
                            <textarea name="deskripsi_cpmk" class="form-control sk-form-control" rows="4" placeholder="Tuliskan Capaian Pembelajaran Mata Kuliah..." required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="sk-form-label">Upload RPS (Opsional, PDF, max 5MB)</label>
                            <input type="file" name="file_rps" class="form-control sk-form-control" accept=".pdf">
                        </div>
                    </div>
                    <div class="modal-footer" style="border-top: 1px solid var(--sk-border); padding: 16px 24px;">
                        <button type="button" class="btn btn-sk-outline btn-sm" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-sk-primary btn-sm">
                            <i class="bi bi-check-lg me-1"></i> Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Edit Mata Kuliah Modals --}}
    @foreach($mataKuliahList as $mk)
    <div class="modal fade" id="editMataKuliahModal{{ $mk->id }}" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content" style="border: none; border-radius: 14px;">
                <form action="{{ route('admin.mata_kuliah.update', $mk->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="modal-header" style="border-bottom: 1px solid var(--sk-border); padding: 20px 24px;">
                        <h5 class="modal-title" style="font-weight: 700; font-size: 1rem;">Edit Mata Kuliah: {{ $mk->kode_mk }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body" style="padding: 24px;">
                        <div class="row g-3">
                            <div class="col-md-6 mb-3">
                                <label class="sk-form-label">Kode MK</label>
                                <input type="text" name="kode_mk" class="form-control sk-form-control" value="{{ $mk->kode_mk }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="sk-form-label">Nama Mata Kuliah</label>
                                <input type="text" name="nama_mk" class="form-control sk-form-control" value="{{ $mk->nama_mk }}" required>
                            </div>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-6">
                                <label class="sk-form-label">SKS</label>
                                <input type="number" name="sks" class="form-control sk-form-control" min="1" max="10" value="{{ $mk->sks }}" required>
                            </div>
                            <div class="col-6">
                                <label class="sk-form-label">Program Studi</label>
                                <input type="text" name="program_studi" class="form-control sk-form-control" value="{{ $mk->program_studi }}" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="sk-form-label">Deskripsi CPMK</label>
                            <textarea name="deskripsi_cpmk" class="form-control sk-form-control" rows="4" required>{{ $mk->deskripsi_cpmk }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="sk-form-label">Upload RPS Baru (Opsional, PDF, max 5MB)</label>
                            <input type="file" name="file_rps" class="form-control sk-form-control" accept=".pdf">
                            @if($mk->file_rps)
                                <small class="text-muted d-block mt-1">Saat ini: <a href="{{ Storage::url($mk->file_rps) }}" target="_blank">Lihat RPS</a>. Upload file baru akan menimpa file lama.</small>
                            @endif
                        </div>
                    </div>
                    <div class="modal-footer" style="border-top: 1px solid var(--sk-border); padding: 16px 24px;">
                        <button type="button" class="btn btn-sk-outline btn-sm" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-sk-primary btn-sm">
                            <i class="bi bi-check-lg me-1"></i> Update Data
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endforeach

    {{-- Delete Mata Kuliah Modals --}}
    @foreach($mataKuliahList as $mk)
    <div class="modal fade" id="deleteMataKuliahModal{{ $mk->id }}" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content" style="border: none; border-radius: 14px;">
                <form action="{{ route('admin.mata_kuliah.destroy', $mk->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <div class="modal-header" style="border-bottom: 1px solid var(--sk-border); padding: 20px 24px;">
                        <h5 class="modal-title text-danger" style="font-weight: 700; font-size: 1rem;">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>Konfirmasi Hapus
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body" style="padding: 24px;">
                        <p class="mb-0">Apakah Anda yakin ingin menghapus mata kuliah <strong>{{ $mk->kode_mk }} - {{ $mk->nama_mk }}</strong>?</p>
                        <p class="text-muted small mt-2 mb-0">Tindakan ini tidak dapat dibatalkan dan akan menghapus file RPS jika ada.</p>
                    </div>
                    <div class="modal-footer" style="border-top: 1px solid var(--sk-border); padding: 16px 24px;">
                        <button type="button" class="btn btn-sk-outline btn-sm" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-sm" style="background: var(--sk-danger); color: white; border: none; padding: 10px 24px; border-radius: 10px; font-weight: 600;">
                            <i class="bi bi-trash3 me-1"></i> Ya, Hapus Data
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endforeach
@endsection
