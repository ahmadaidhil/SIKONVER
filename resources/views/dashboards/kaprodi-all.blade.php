@extends('layouts.app')

@section('title', 'Semua Pengajuan Konversi')

@section('content')
    {{-- Back Button --}}
    <a href="{{ route('kaprodi.dashboard') }}" class="d-inline-flex align-items-center mb-3" style="color: var(--sk-accent-warm); text-decoration: none; font-weight: 600; font-size: 0.88rem;">
        <i class="bi bi-arrow-left me-2"></i> Kembali ke Dashboard
    </a>

    {{-- Hero Banner --}}
    <div class="sk-hero animate-in">
        <div class="hero-label">Semua Pengajuan</div>
        <h2>Riwayat Pengajuan Konversi SKS</h2>
        <p>Daftar lengkap seluruh pengajuan konversi dari semua mahasiswa.</p>
    </div>

    {{-- Main Table --}}
    <div class="sk-card animate-in">
        <div class="sk-card-header">
            <h5 class="sk-card-title">Semua Pengajuan ({{ $allKegiatan->sum(fn($k) => $k->pengajuanKonversi->count()) }} total)</h5>
        </div>

        <div class="table-responsive">
            <table class="sk-table">
                <thead>
                    <tr>
                        <th>Mahasiswa</th>
                        <th>Program MBKM</th>
                        <th>Mata Kuliah</th>
                        <th>Skor AI</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @php $hasData = false; @endphp
                    @foreach($allKegiatan as $kegiatan)
                        @foreach($kegiatan->pengajuanKonversi as $pengajuan)
                            @php $hasData = true; @endphp
                            @php
                                $colors = ['#8b2020', '#2c3e50', '#27ae60', '#e67e22', '#8e44ad', '#16a085'];
                                $colorIndex = $kegiatan->user->id % count($colors);
                                $initials = collect(explode(' ', $kegiatan->user->name))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->join('');
                                $score = $pengajuan->ai_similarity_score;
                                $scoreColor = $score >= 80 ? '#27ae60' : ($score >= 60 ? '#f39c12' : '#e74c3c');
                            @endphp
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="sk-avatar-circle" style="background: {{ $colors[$colorIndex] }}; width: 30px; height: 30px; font-size: 0.65rem;">
                                            {{ $initials }}
                                        </div>
                                        <div>
                                            <div style="font-weight: 600; font-size: 0.82rem;">{{ $kegiatan->user->name }}</div>
                                            <div style="font-size: 0.72rem; color: var(--sk-text-muted);">{{ $kegiatan->user->nim }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td style="font-size: 0.82rem;">{{ $kegiatan->nama_program }}</td>
                                <td>
                                    <div style="font-weight: 600; font-size: 0.82rem;">{{ $pengajuan->mataKuliah->nama_mk }}</div>
                                    <div style="font-size: 0.72rem; color: var(--sk-text-muted);">{{ $pengajuan->mataKuliah->kode_mk }} · {{ $pengajuan->mataKuliah->sks }} SKS</div>
                                </td>
                                <td>
                                    <span style="font-weight: 700; color: {{ $scoreColor }}; font-size: 0.88rem;">{{ number_format($score, 0) }}%</span>
                                </td>
                                <td>
                                    @if($pengajuan->isApproved())
                                        <span class="sk-badge sk-badge-approved"><i class="bi bi-check-circle-fill me-1"></i> Disetujui</span>
                                    @elseif($pengajuan->isRejected())
                                        <span class="sk-badge sk-badge-rejected"><i class="bi bi-x-circle-fill me-1"></i> Ditolak</span>
                                    @else
                                        <span class="sk-badge sk-badge-pending"><i class="bi bi-clock me-1"></i> Pending</span>
                                    @endif
                                </td>
                                <td style="font-size: 0.82rem;">{{ $pengajuan->created_at->format('d M Y') }}</td>
                                <td>
                                    <a href="{{ route('kaprodi.review.show', $kegiatan) }}" class="btn btn-sk-primary btn-sm" style="padding: 4px 12px; font-size: 0.75rem;">
                                        <i class="bi bi-eye me-1"></i> Review
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    @endforeach

                    @if(!$hasData)
                        <tr>
                            <td colspan="7" class="text-center py-4" style="color: var(--sk-text-muted);">
                                <i class="bi bi-inbox" style="font-size: 2rem; opacity: 0.4;"></i>
                                <p class="mt-2 mb-0">Belum ada data pengajuan konversi.</p>
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
@endsection
