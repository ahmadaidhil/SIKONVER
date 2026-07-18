@extends('layouts.app')

@section('title', 'Semua Rekomendasi Konversi')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4 animate-in">
        <h4 style="font-weight: 800; color: var(--sk-text); margin: 0;">Semua Rekomendasi Konversi SKS</h4>
        <a href="{{ route('mahasiswa.dashboard') }}" class="btn btn-sk-outline btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard
        </a>
    </div>

    <div class="sk-card animate-in">
        <div class="sk-card-header">
            <h5 class="sk-card-title">Daftar Mata Kuliah Hasil Pemetaan AI</h5>
            <span style="font-size: 0.82rem; color: var(--sk-text-muted);">Menampilkan seluruh mata kuliah yang memiliki skor kemiripan CPMK</span>
        </div>

        <div class="table-responsive">
            <table class="sk-table">
                <thead>
                    <tr>
                        <th>Mata Kuliah & Program MBKM</th>
                        <th>Kecocokan AI</th>
                        <th>Status Review</th>
                        <th>Catatan Kaprodi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengajuanList as $pengajuan)
                        @php
                            $score = $pengajuan->ai_similarity_score;
                            $scoreColor = $score >= 80 ? '#27ae60' : ($score >= 60 ? '#f39c12' : '#e74c3c');
                        @endphp
                        <tr>
                            <td>
                                <div style="font-weight: 700; color: var(--sk-text);">{{ $pengajuan->mataKuliah->nama_mk }}</div>
                                <div style="font-size: 0.78rem; color: var(--sk-text-muted); margin-top: 2px;">
                                    {{ $pengajuan->mataKuliah->kode_mk }} • <strong style="color: var(--sk-accent-warm);">{{ $pengajuan->mataKuliah->sks }} SKS</strong>
                                </div>
                                <div style="font-size: 0.75rem; color: var(--sk-text-muted); margin-top: 4px; padding-top: 4px; border-top: 1px dashed var(--sk-border);">
                                    Kegiatan: {{ $pengajuan->kegiatanMbkm->nama_program }} ({{ $pengajuan->kegiatanMbkm->nama_mitra }})
                                </div>
                            </td>
                            <td style="min-width: 150px;">
                                <div class="d-flex justify-content-between mb-1" style="font-size: 0.78rem; font-weight: 700; color: {{ $scoreColor }};">
                                    <span>Kecocokan AI</span>
                                    <span>{{ number_format($score, 0) }}%</span>
                                </div>
                                <div style="height: 6px; background: #eee; border-radius: 3px; overflow: hidden;">
                                    <div style="height: 100%; width: {{ $score }}%; background: {{ $scoreColor }}; border-radius: 3px;"></div>
                                </div>
                            </td>
                            <td>
                                @if($pengajuan->isApproved())
                                    <span class="sk-badge sk-badge-approved"><i class="bi bi-check-circle me-1"></i> Disetujui</span>
                                @elseif($pengajuan->isRejected())
                                    <span class="sk-badge" style="background: rgba(231,76,60,0.1); color: #e74c3c;"><i class="bi bi-x-circle me-1"></i> Ditolak</span>
                                @else
                                    <span class="sk-badge sk-badge-pending"><i class="bi bi-hourglass-split me-1"></i> Pending</span>
                                @endif
                                
                                @if($pengajuan->approved_at)
                                    <div style="font-size: 0.7rem; color: var(--sk-text-muted); margin-top: 4px;">
                                        {{ $pengajuan->approved_at->format('d M Y') }}
                                    </div>
                                @endif
                            </td>
                            <td style="max-width: 250px;">
                                @if($pengajuan->catatan_kaprodi)
                                    <p style="font-size: 0.8rem; margin: 0; color: var(--sk-text); line-height: 1.4;">
                                        "{{ $pengajuan->catatan_kaprodi }}"
                                    </p>
                                    @if($pengajuan->approvedByUser)
                                        <div style="font-size: 0.7rem; color: var(--sk-text-muted); margin-top: 4px;">
                                            — {{ $pengajuan->approvedByUser->name }}
                                        </div>
                                    @endif
                                @else
                                    <span style="font-size: 0.8rem; color: var(--sk-text-muted); font-style: italic;">Belum ada catatan.</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-5">
                                <i class="bi bi-inbox" style="font-size: 2.5rem; color: var(--sk-text-muted); opacity: 0.4;"></i>
                                <p class="mt-3 mb-0" style="color: var(--sk-text-muted);">Anda belum memiliki data pengajuan konversi.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
