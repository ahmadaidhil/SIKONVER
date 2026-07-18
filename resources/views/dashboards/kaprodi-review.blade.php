@extends('layouts.app')

@section('title', 'Review Pengajuan - ' . $kegiatan->user->name)

@section('content')
    {{-- Back Button --}}
    <a href="{{ route('kaprodi.dashboard') }}" class="d-inline-flex align-items-center mb-3" style="color: var(--sk-accent-warm); text-decoration: none; font-weight: 600; font-size: 0.88rem;">
        <i class="bi bi-arrow-left me-2"></i> Kembali ke Dashboard
    </a>

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="alert alert-success" style="font-size: 0.85rem; border-radius: 10px;">
            <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger" style="font-size: 0.85rem; border-radius: 10px;">
            <i class="bi bi-exclamation-triangle me-1"></i> {{ session('error') }}
        </div>
    @endif

    <div class="row g-4">
        {{-- Left: Student Info --}}
        <div class="col-lg-4">
            <div class="sk-card animate-in">
                <div class="sk-card-header">
                    <h5 class="sk-card-title">Informasi Mahasiswa</h5>
                </div>

                @php
                    $colors = ['#8b2020', '#2c3e50', '#27ae60', '#e67e22', '#8e44ad', '#16a085'];
                    $colorIndex = $kegiatan->user->id % count($colors);
                    $initials = collect(explode(' ', $kegiatan->user->name))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->join('');
                @endphp

                <div class="text-center mb-3">
                    <div class="sk-avatar-circle mx-auto mb-2" style="background: {{ $colors[$colorIndex] }}; width: 56px; height: 56px; font-size: 1.1rem;">
                        {{ $initials }}
                    </div>
                    <h6 style="font-weight: 700; margin-bottom: 2px;">{{ $kegiatan->user->name }}</h6>
                    <span style="font-size: 0.82rem; color: var(--sk-text-muted);">NIM: {{ $kegiatan->user->nim }}</span>
                </div>

                <div style="border-top: 1px solid var(--sk-border); padding-top: 14px;">
                    <div class="d-flex justify-content-between mb-2" style="font-size: 0.82rem;">
                        <span style="color: var(--sk-text-muted);">Program Studi</span>
                        <span style="font-weight: 600;">{{ $kegiatan->user->program_studi }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2" style="font-size: 0.82rem;">
                        <span style="color: var(--sk-text-muted);">Program MBKM</span>
                        <span style="font-weight: 600;">{{ $kegiatan->nama_program }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2" style="font-size: 0.82rem;">
                        <span style="color: var(--sk-text-muted);">Mitra</span>
                        <span style="font-weight: 600;">{{ $kegiatan->nama_mitra }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2" style="font-size: 0.82rem;">
                        <span style="color: var(--sk-text-muted);">Posisi</span>
                        <span style="font-weight: 600;">{{ $kegiatan->posisi }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2" style="font-size: 0.82rem;">
                        <span style="color: var(--sk-text-muted);">Jumlah SKS Diajukan</span>
                        <span style="font-weight: 600;">{{ $kegiatan->jumlah_sks }} SKS</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2" style="font-size: 0.82rem;">
                        <span style="color: var(--sk-text-muted);">Tanggal Pengajuan</span>
                        <span style="font-weight: 600;">{{ $kegiatan->created_at->format('d M Y') }}</span>
                    </div>
                </div>

                {{-- Deskripsi Kegiatan --}}
                <div style="border-top: 1px solid var(--sk-border); padding-top: 14px; margin-top: 6px;">
                    <h6 style="font-size: 0.78rem; font-weight: 700; text-transform: uppercase; color: var(--sk-text-muted); letter-spacing: 0.5px; margin-bottom: 8px;">
                        <i class="bi bi-file-text me-1"></i> Deskripsi Kegiatan / Silabus
                    </h6>
                    <p style="font-size: 0.82rem; color: var(--sk-text); line-height: 1.6; margin: 0;">
                        {{ $kegiatan->deskripsi_kegiatan }}
                    </p>
                </div>

                {{-- File Link --}}
                @if($kegiatan->file_path)
                    <div style="border-top: 1px solid var(--sk-border); padding-top: 14px; margin-top: 14px;">
                        <a href="{{ asset('storage/' . $kegiatan->file_path) }}" target="_blank" class="btn btn-sk-outline w-100 btn-sm">
                            <i class="bi bi-file-earmark-pdf me-1"></i> Lihat Dokumen PDF
                        </a>
                    </div>
                @endif

                {{-- Bulk Approve --}}
                @if($pengajuanList->where('status_approval', 'pending')->count() > 1)
                    <div style="border-top: 1px solid var(--sk-border); padding-top: 14px; margin-top: 14px;">
                        <form method="POST" action="{{ route('kaprodi.review.approveAll', $kegiatan) }}" onsubmit="return confirm('Yakin ingin menyetujui SEMUA pengajuan ini?')">
                            @csrf
                            <button type="submit" class="btn btn-sk-success w-100">
                                <i class="bi bi-check-all me-1"></i> Setujui Semua ({{ $pengajuanList->where('status_approval', 'pending')->count() }})
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        </div>

        {{-- Right: Comparison Table --}}
        <div class="col-lg-8">
            <div class="sk-card animate-in">
                <div class="sk-card-header">
                    <h5 class="sk-card-title">Perbandingan Silabus vs CPMK Mata Kuliah</h5>
                    <span style="font-size: 0.82rem; color: var(--sk-text-muted);">{{ $pengajuanList->count() }} hasil ditemukan</span>
                </div>

                @foreach($pengajuanList as $pengajuan)
                    @php
                        $score = $pengajuan->ai_similarity_score;
                        $scoreColor = $score >= 80 ? '#27ae60' : ($score >= 60 ? '#f39c12' : '#e74c3c');
                        $scoreBg = $score >= 80 ? '39,174,96' : ($score >= 60 ? '243,156,18' : '231,76,60');
                        $scoreLabel = $score >= 80 ? 'Sangat Relevan' : ($score >= 60 ? 'Cukup Relevan' : 'Kurang Relevan');
                    @endphp

                    <div style="border: 1px solid var(--sk-border); border-radius: 12px; padding: 20px; margin-bottom: 16px; {{ $pengajuan->isApproved() ? 'border-left: 4px solid #27ae60;' : ($pengajuan->isRejected() ? 'border-left: 4px solid #e74c3c;' : 'border-left: 4px solid ' . $scoreColor . ';') }}">

                        {{-- Header: MK Name + Score --}}
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <h6 style="font-weight: 700; font-size: 0.95rem; margin-bottom: 2px;">
                                    {{ $pengajuan->mataKuliah->nama_mk }}
                                </h6>
                                <span style="font-size: 0.78rem; color: var(--sk-text-muted);">
                                    {{ $pengajuan->mataKuliah->kode_mk }} · {{ $pengajuan->mataKuliah->sks }} SKS · {{ $pengajuan->mataKuliah->program_studi }}
                                </span>
                            </div>
                            <div class="text-end">
                                <div style="font-size: 1.4rem; font-weight: 800; color: {{ $scoreColor }};">
                                    {{ number_format($score, 0) }}%
                                </div>
                                <span style="font-size: 0.72rem; font-weight: 600; color: {{ $scoreColor }};">{{ $scoreLabel }}</span>
                            </div>
                        </div>

                        {{-- Progress Bar --}}
                        <div style="height: 6px; background: #eee; border-radius: 3px; overflow: hidden; margin-bottom: 16px;">
                            <div style="height: 100%; width: {{ $score }}%; background: {{ $scoreColor }}; border-radius: 3px; transition: width 0.6s ease;"></div>
                        </div>

                        {{-- Side-by-side comparison --}}
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <div style="background: var(--sk-bg); border-radius: 10px; padding: 14px;">
                                    <div style="font-size: 0.72rem; font-weight: 600; color: var(--sk-text-muted); text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px;">
                                        <i class="bi bi-file-text me-1"></i> Silabus Mahasiswa
                                    </div>
                                    <p style="font-size: 0.82rem; color: var(--sk-text); line-height: 1.6; margin: 0;">
                                        {{ Str::limit($kegiatan->deskripsi_kegiatan, 250) }}
                                    </p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div style="background: var(--sk-bg); border-radius: 10px; padding: 14px;">
                                    <div style="font-size: 0.72rem; font-weight: 600; color: var(--sk-text-muted); text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px;">
                                        <i class="bi bi-book me-1"></i> CPMK Mata Kuliah
                                    </div>
                                    <p style="font-size: 0.82rem; color: var(--sk-text); line-height: 1.6; margin: 0;">
                                        {{ $pengajuan->mataKuliah->deskripsi_cpmk }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        {{-- Status / Actions --}}
                        @if($pengajuan->isApproved())
                            <div style="background: rgba(39,174,96,0.06); border-radius: 10px; padding: 12px 16px;">
                                <div class="d-flex align-items-center gap-2">
                                    <i class="bi bi-check-circle-fill" style="color: #27ae60;"></i>
                                    <span style="font-weight: 600; font-size: 0.85rem; color: #27ae60;">Disetujui</span>
                                    <span style="font-size: 0.78rem; color: var(--sk-text-muted); margin-left: auto;">
                                        {{ $pengajuan->approved_at?->format('d M Y H:i') }}
                                    </span>
                                </div>
                                @if($pengajuan->catatan_kaprodi)
                                    <p style="font-size: 0.78rem; color: var(--sk-text-muted); margin: 6px 0 0 28px;">{{ $pengajuan->catatan_kaprodi }}</p>
                                @endif
                            </div>

                        @elseif($pengajuan->isRejected())
                            <div style="background: rgba(231,76,60,0.06); border-radius: 10px; padding: 12px 16px;">
                                <div class="d-flex align-items-center gap-2">
                                    <i class="bi bi-x-circle-fill" style="color: #e74c3c;"></i>
                                    <span style="font-weight: 600; font-size: 0.85rem; color: #e74c3c;">Ditolak</span>
                                    <span style="font-size: 0.78rem; color: var(--sk-text-muted); margin-left: auto;">
                                        {{ $pengajuan->approved_at?->format('d M Y H:i') }}
                                    </span>
                                </div>
                                @if($pengajuan->catatan_kaprodi)
                                    <p style="font-size: 0.78rem; color: var(--sk-text-muted); margin: 6px 0 0 28px;">{{ $pengajuan->catatan_kaprodi }}</p>
                                @endif
                            </div>

                        @else
                            {{-- Pending: show approve/reject actions --}}
                            <div class="row g-2">
                                <div class="col-md-8">
                                    <input type="text" class="form-control sk-form-control" id="catatan_{{ $pengajuan->id }}" placeholder="Catatan (opsional untuk approve, wajib untuk reject)..." style="font-size: 0.82rem;">
                                </div>
                                <div class="col-md-2">
                                    <form method="POST" action="{{ route('kaprodi.review.approve', $pengajuan) }}" class="d-inline w-100">
                                        @csrf
                                        <input type="hidden" name="catatan_kaprodi" id="approve_catatan_{{ $pengajuan->id }}">
                                        <button type="submit" class="btn btn-sk-success w-100 btn-sm" onclick="document.getElementById('approve_catatan_{{ $pengajuan->id }}').value = document.getElementById('catatan_{{ $pengajuan->id }}').value;">
                                            <i class="bi bi-check-lg me-1"></i> Setujui
                                        </button>
                                    </form>
                                </div>
                                <div class="col-md-2">
                                    <form method="POST" action="{{ route('kaprodi.review.reject', $pengajuan) }}" class="d-inline w-100" onsubmit="var c = document.getElementById('catatan_{{ $pengajuan->id }}').value; if(!c){ alert('Catatan wajib diisi untuk menolak.'); return false; } document.getElementById('reject_catatan_{{ $pengajuan->id }}').value = c;">
                                        @csrf
                                        <input type="hidden" name="catatan_kaprodi" id="reject_catatan_{{ $pengajuan->id }}">
                                        <button type="submit" class="btn btn-sk-danger-outline w-100 btn-sm">
                                            <i class="bi bi-x-lg me-1"></i> Tolak
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endif
                    </div>
                @endforeach

                @if($pengajuanList->isEmpty())
                    <div style="text-align: center; padding: 48px 0; color: var(--sk-text-muted);">
                        <i class="bi bi-inbox" style="font-size: 2.5rem; opacity: 0.3;"></i>
                        <p class="mt-2">Belum ada hasil analisis AI untuk kegiatan ini.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
