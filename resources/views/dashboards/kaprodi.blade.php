@extends('layouts.app')

@section('title', 'Dashboard Kaprodi')

@section('content')
    {{-- Hero Banner --}}
    <div class="sk-hero animate-in">
        <div class="hero-label">Overview</div>
        <h2>Selamat datang kembali, Kaprodi!</h2>
        <p>Anda memiliki beberapa pengajuan konversi SKS yang memerlukan perhatian hari ini.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success mb-4" style="font-size: 0.85rem; border-radius: 10px;">
            <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
        </div>
    @endif

    {{-- Stat Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-xl-3 col-sm-6 animate-in">
            <div class="sk-stat-card">
                <div class="sk-stat-icon warning">
                    <i class="bi bi-hand-thumbs-up"></i>
                </div>
                <div>
                    <div class="sk-stat-value">{{ $pendingCount }}</div>
                    <div class="sk-stat-label">Menunggu Persetujuan</div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6 animate-in">
            <div class="sk-stat-card">
                <div class="sk-stat-icon success">
                    <i class="bi bi-check-circle"></i>
                </div>
                <div>
                    <div class="sk-stat-value">{{ $approvedCount }}</div>
                    <div class="sk-stat-label">Selesai Diproses</div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6 animate-in">
            <div class="sk-stat-card">
                <div class="sk-stat-icon primary">
                    <i class="bi bi-people"></i>
                </div>
                <div>
                    <div class="sk-stat-value">{{ $totalMahasiswa }}</div>
                    <div class="sk-stat-label">Total Mahasiswa MBKM</div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6 animate-in">
            <div class="sk-stat-card">
                <div class="sk-stat-icon danger">
                    <i class="bi bi-x-circle"></i>
                </div>
                <div>
                    <div class="sk-stat-value">{{ $rejectedCount }}</div>
                    <div class="sk-stat-label">Ditolak (Bulan ini)</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- Pengajuan Table --}}
        <div class="col-lg-7">
            <div class="sk-card animate-in">
                <div class="sk-card-header">
                    <h5 class="sk-card-title">Daftar Pengajuan Konversi</h5>
                    <a href="#" style="color: var(--sk-text-muted); font-size: 0.82rem; font-weight: 600; text-decoration: none;">Lihat Semua</a>
                </div>

                <div class="table-responsive">
                    <table class="sk-table">
                        <thead>
                            <tr>
                                <th>Mahasiswa</th>
                                <th>Program MBKM</th>
                                <th>Tanggal Pengajuan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pendingSubmissions as $kegiatan)
                                @php
                                    $colors = ['#8b2020', '#2c3e50', '#27ae60', '#e67e22', '#8e44ad', '#16a085'];
                                    $colorIndex = $kegiatan->user->id % count($colors);
                                    $initials = collect(explode(' ', $kegiatan->user->name))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->join('');
                                @endphp
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="sk-avatar-circle" style="background: {{ $colors[$colorIndex] }};">
                                                {{ $initials }}
                                            </div>
                                            <div>
                                                <div style="font-weight: 600; font-size: 0.88rem;">{{ $kegiatan->user->name }}</div>
                                                <div style="font-size: 0.75rem; color: var(--sk-text-muted);">NIM: {{ $kegiatan->user->nim }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span style="font-size: 0.85rem;">{{ $kegiatan->nama_program }} - {{ $kegiatan->nama_mitra }}</span>
                                    </td>
                                    <td>
                                        <span style="font-size: 0.85rem;">{{ $kegiatan->created_at->format('d M Y') }}</span>
                                    </td>
                                    <td>
                                        <a href="{{ route('kaprodi.review.show', $kegiatan) }}" class="btn btn-sk-primary btn-sm" style="padding: 6px 16px; font-size: 0.78rem;">
                                            Review
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4" style="color: var(--sk-text-muted);">
                                        <i class="bi bi-inbox" style="font-size: 2rem; opacity: 0.4;"></i>
                                        <p class="mt-2 mb-0">Belum ada pengajuan yang perlu di-review.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Quick Review Panel --}}
        <div class="col-lg-5">
            <div class="sk-card animate-in" id="quickReviewPanel">
                <div class="sk-card-header">
                    <h5 class="sk-card-title">Panel Review Cepat</h5>
                    <button class="btn-close" style="font-size: 0.7rem;" aria-label="Close"></button>
                </div>

                @if($pendingSubmissions->count() > 0)
                    @php $firstKegiatan = $pendingSubmissions->first(); @endphp
                    <p style="font-size: 0.85rem; color: var(--sk-text-muted); margin-bottom: 16px;">
                        {{ $firstKegiatan->user->name }} - {{ $firstKegiatan->nama_program }} {{ $firstKegiatan->nama_mitra }}
                    </p>

                    {{-- Side by side comparison --}}
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <div style="background: var(--sk-bg); border-radius: 10px; padding: 14px;">
                                <div style="font-size: 0.72rem; font-weight: 600; color: var(--sk-text-muted); text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px;">
                                    <i class="bi bi-file-text me-1"></i> Silabus Mahasiswa
                                </div>
                                <div style="font-weight: 600; font-size: 0.85rem; margin-bottom: 6px;">{{ $firstKegiatan->posisi }}</div>
                                <ul style="font-size: 0.78rem; color: var(--sk-text-muted); padding-left: 16px; margin: 0; line-height: 1.8;">
                                    @foreach(array_slice(explode('.', $firstKegiatan->deskripsi_kegiatan), 0, 4) as $point)
                                        @if(trim($point))
                                            <li>{{ trim($point) }}</li>
                                        @endif
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                        <div class="col-6">
                            <div style="background: var(--sk-bg); border-radius: 10px; padding: 14px;">
                                <div style="font-size: 0.72rem; font-weight: 600; color: var(--sk-text-muted); text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px;">
                                    <i class="bi bi-book me-1"></i> CPL Mata Kuliah
                                </div>
                                @if($firstKegiatan->pengajuanKonversi->count() > 0)
                                    @php $firstPengajuan = $firstKegiatan->pengajuanKonversi->first(); @endphp
                                    <div style="font-weight: 600; font-size: 0.85rem; margin-bottom: 6px;">
                                        {{ $firstPengajuan->mataKuliah->nama_mk }} ({{ $firstPengajuan->mataKuliah->sks }} SKS)
                                    </div>
                                    <ul style="font-size: 0.78rem; color: var(--sk-text-muted); padding-left: 16px; margin: 0; line-height: 1.8;">
                                        @foreach(array_slice(explode('.', $firstPengajuan->mataKuliah->deskripsi_cpl), 0, 4) as $point)
                                            @if(trim($point))
                                                <li>{{ trim($point) }}</li>
                                            @endif
                                        @endforeach
                                    </ul>
                                @else
                                    <p style="font-size: 0.82rem; color: var(--sk-text-muted);">Belum ada mapping mata kuliah.</p>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- AI Score --}}
                    @if($firstKegiatan->pengajuanKonversi->count() > 0)
                        @php
                            $topScore = $firstKegiatan->pengajuanKonversi->max('ai_similarity_score');
                            $scoreColor = $topScore >= 80 ? '#27ae60' : ($topScore >= 60 ? '#f39c12' : '#e74c3c');
                        @endphp
                        <div style="background: rgba({{ $topScore >= 80 ? '39,174,96' : ($topScore >= 60 ? '243,156,18' : '231,76,60') }}, 0.06); border-radius: 12px; padding: 14px 16px; margin-bottom: 16px;">
                            <div class="d-flex align-items-center gap-3">
                                <div style="width: 40px; height: 40px; background: {{ $scoreColor }}; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                    <i class="bi bi-stars" style="color: #fff; font-size: 1rem;"></i>
                                </div>
                                <div>
                                    <div style="font-weight: 700; font-size: 0.9rem; color: {{ $scoreColor }};">
                                        AI Match: {{ number_format($topScore, 0) }}% -
                                        {{ $topScore >= 80 ? 'Sangat Relevan' : ($topScore >= 60 ? 'Cukup Relevan' : 'Kurang Relevan') }}
                                    </div>
                                    <div style="font-size: 0.78rem; color: var(--sk-text-muted);">
                                        Kompetensi teknis selaras dengan CPL.
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- Action Buttons --}}
                    <div class="d-grid mb-2">
                        <button class="btn btn-sk-success">
                            <i class="bi bi-check-lg me-1"></i> Setujui Konversi
                        </button>
                    </div>
                    <div class="row g-2">
                        <div class="col-6">
                            <button class="btn btn-sk-danger-outline w-100">
                                <i class="bi bi-x-lg me-1"></i> Tolak
                            </button>
                        </div>
                        <div class="col-6">
                            <button class="btn btn-sk-outline w-100">
                                <i class="bi bi-pencil me-1"></i> Edit Mapping SKS
                            </button>
                        </div>
                    </div>
                @else
                    <div style="text-align: center; padding: 32px 0; color: var(--sk-text-muted);">
                        <i class="bi bi-clipboard-check" style="font-size: 2.5rem; opacity: 0.3;"></i>
                        <p class="mt-2">Pilih pengajuan untuk memulai review.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
