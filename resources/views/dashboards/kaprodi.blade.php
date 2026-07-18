@extends('layouts.app')

@section('title', 'Dashboard Kaprodi')

@section('content')
    {{-- Hero Banner --}}
    <div class="sk-hero animate-in">
        <div class="hero-label">Overview</div>
        <h2>Selamat datang kembali, Kaprodi!</h2>
        <p>Anda memiliki beberapa pengajuan konversi SKS yang memerlukan perhatian hari ini.</p>
    </div>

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
                    <a href="{{ route('kaprodi.all') }}" style="color: var(--sk-accent-warm); font-size: 0.82rem; font-weight: 600; text-decoration: none;">Lihat Semua</a>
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
                            @forelse($pendingSubmissions as $index => $kegiatan)
                                @php
                                    $colors = ['#8b2020', '#2c3e50', '#27ae60', '#e67e22', '#8e44ad', '#16a085'];
                                    $colorIndex = $kegiatan->user->id % count($colors);
                                    $initials = collect(explode(' ', $kegiatan->user->name))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->join('');
                                @endphp
                                <tr class="kegiatan-row {{ $index === 0 ? 'table-active' : '' }}" data-index="{{ $index }}" style="cursor: pointer;">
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
                                        <p class="mt-2 mb-0">Semua pengajuan sudah selesai di-review. 🎉</p>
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
                </div>

                @if($pendingSubmissions->count() > 0)
                    @foreach($pendingSubmissions as $index => $kegiatan)
                        @php $firstPengajuan = $kegiatan->pengajuanKonversi->first(); @endphp
                        <div class="review-panel-content {{ $index === 0 ? '' : 'd-none' }}" data-panel-index="{{ $index }}">

                            <p style="font-size: 0.85rem; color: var(--sk-text-muted); margin-bottom: 16px;">
                                <strong>{{ $kegiatan->user->name }}</strong> — {{ $kegiatan->nama_program }} {{ $kegiatan->nama_mitra }}
                            </p>

                            {{-- Side by side comparison --}}
                            <div class="row g-3 mb-3">
                                <div class="col-6">
                                    <div style="background: var(--sk-bg); border-radius: 10px; padding: 14px;">
                                        <div style="font-size: 0.72rem; font-weight: 600; color: var(--sk-text-muted); text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px;">
                                            <i class="bi bi-file-text me-1"></i> Silabus Mahasiswa
                                        </div>
                                        <div style="font-weight: 600; font-size: 0.85rem; margin-bottom: 6px;">{{ $kegiatan->posisi }}</div>
                                        <ul style="font-size: 0.78rem; color: var(--sk-text-muted); padding-left: 16px; margin: 0; line-height: 1.8;">
                                            @foreach(array_slice(explode('.', $kegiatan->deskripsi_kegiatan), 0, 4) as $point)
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
                                            <i class="bi bi-book me-1"></i> CPMK Mata Kuliah
                                        </div>
                                        @if($firstPengajuan)
                                            <div style="font-weight: 600; font-size: 0.85rem; margin-bottom: 6px;">
                                                {{ $firstPengajuan->mataKuliah->nama_mk }} ({{ $firstPengajuan->mataKuliah->sks }} SKS)
                                            </div>
                                            <p style="font-size: 0.78rem; color: var(--sk-text-muted); margin: 0; line-height: 1.8;">
                                                {{ Str::limit($firstPengajuan->mataKuliah->deskripsi_cpmk, 200) }}
                                            </p>
                                        @else
                                            <p style="font-size: 0.82rem; color: var(--sk-text-muted);">Belum ada mapping mata kuliah.</p>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            {{-- AI Score --}}
                            @if($firstPengajuan)
                                @php
                                    $topScore = $kegiatan->pengajuanKonversi->max('ai_similarity_score');
                                    $scoreColor = $topScore >= 80 ? '#27ae60' : ($topScore >= 60 ? '#f39c12' : '#e74c3c');
                                    $scoreBgRgb = $topScore >= 80 ? '39,174,96' : ($topScore >= 60 ? '243,156,18' : '231,76,60');
                                @endphp
                                <div style="background: rgba({{ $scoreBgRgb }}, 0.06); border-radius: 12px; padding: 14px 16px; margin-bottom: 16px;">
                                    <div class="d-flex align-items-center gap-3">
                                        <div style="width: 40px; height: 40px; background: {{ $scoreColor }}; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <i class="bi bi-stars" style="color: #fff; font-size: 1rem;"></i>
                                        </div>
                                        <div>
                                            <div style="font-weight: 700; font-size: 0.9rem; color: {{ $scoreColor }};">
                                                AI Match: {{ number_format($topScore, 0) }}% —
                                                {{ $topScore >= 80 ? 'Sangat Relevan' : ($topScore >= 60 ? 'Cukup Relevan' : 'Kurang Relevan') }}
                                            </div>
                                            <div style="font-size: 0.78rem; color: var(--sk-text-muted);">
                                                {{ $kegiatan->pengajuanKonversi->count() }} mata kuliah dipetakan oleh AI.
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Action Buttons — Functional --}}
                                <form method="POST" action="{{ route('kaprodi.review.approve', $firstPengajuan) }}">
                                    @csrf
                                    <input type="hidden" name="catatan_kaprodi" value="Disetujui via Quick Review Panel.">
                                    <div class="d-grid mb-2">
                                        <button type="submit" class="btn btn-sk-success">
                                            <i class="bi bi-check-lg me-1"></i> Setujui Konversi
                                        </button>
                                    </div>
                                </form>
                                <div class="row g-2">
                                    <div class="col-6">
                                        <button class="btn btn-sk-danger-outline w-100" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $firstPengajuan->id }}">
                                            <i class="bi bi-x-lg me-1"></i> Tolak
                                        </button>
                                    </div>
                                    <div class="col-6">
                                        <a href="{{ route('kaprodi.review.show', $kegiatan) }}" class="btn btn-sk-outline w-100">
                                            <i class="bi bi-pencil me-1"></i> Detail Review
                                        </a>
                                    </div>
                                </div>
                            @else
                                <div class="d-grid">
                                    <a href="{{ route('kaprodi.review.show', $kegiatan) }}" class="btn btn-sk-primary">
                                        <i class="bi bi-arrow-right me-1"></i> Buka Detail Review
                                    </a>
                                </div>
                            @endif
                        </div>
                    @endforeach
                @else
                    <div style="text-align: center; padding: 32px 0; color: var(--sk-text-muted);">
                        <i class="bi bi-clipboard-check" style="font-size: 2.5rem; opacity: 0.3;"></i>
                        <p class="mt-2">Tidak ada pengajuan yang perlu di-review saat ini.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Reject Modals --}}
    @if($pendingSubmissions->count() > 0)
        @foreach($pendingSubmissions as $kegiatan)
            @php $firstPengajuan = $kegiatan->pengajuanKonversi->first(); @endphp
            @if($firstPengajuan)
                <div class="modal fade" id="rejectModal{{ $firstPengajuan->id }}" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content" style="border: none; border-radius: 14px;">
                            <form method="POST" action="{{ route('kaprodi.review.reject', $firstPengajuan) }}">
                                @csrf
                                <div class="modal-header" style="border-bottom: 1px solid var(--sk-border); padding: 20px 24px;">
                                    <h5 class="modal-title text-danger" style="font-weight: 700; font-size: 1rem;">
                                        <i class="bi bi-x-circle me-2"></i>Tolak Pengajuan
                                    </h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body" style="padding: 24px;">
                                    <p style="font-size: 0.88rem; margin-bottom: 16px;">
                                        Tolak pengajuan konversi <strong>{{ $firstPengajuan->mataKuliah->nama_mk }}</strong>
                                        oleh <strong>{{ $kegiatan->user->name }}</strong>?
                                    </p>
                                    <div class="mb-3">
                                        <label class="sk-form-label">Alasan Penolakan <span class="text-danger">*</span></label>
                                        <textarea name="catatan_kaprodi" class="form-control sk-form-control" rows="3" placeholder="Jelaskan alasan penolakan..." required></textarea>
                                    </div>
                                </div>
                                <div class="modal-footer" style="border-top: 1px solid var(--sk-border); padding: 16px 24px;">
                                    <button type="button" class="btn btn-sk-outline btn-sm" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-sm" style="background: var(--sk-danger); color: white; border: none; padding: 10px 24px; border-radius: 10px; font-weight: 600;">
                                        <i class="bi bi-x-lg me-1"></i> Tolak Pengajuan
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @endif
        @endforeach
    @endif
@endsection

@push('scripts')
<script>
    // Interactive row selection for quick review panel
    document.querySelectorAll('.kegiatan-row').forEach(row => {
        row.addEventListener('click', function(e) {
            // Don't trigger if clicking the Review button
            if (e.target.closest('a')) return;

            const index = this.dataset.index;

            // Update active row styling
            document.querySelectorAll('.kegiatan-row').forEach(r => r.classList.remove('table-active'));
            this.classList.add('table-active');

            // Toggle panel content
            document.querySelectorAll('.review-panel-content').forEach(p => p.classList.add('d-none'));
            const targetPanel = document.querySelector(`.review-panel-content[data-panel-index="${index}"]`);
            if (targetPanel) targetPanel.classList.remove('d-none');
        });
    });
</script>
@endpush

@push('styles')
<style>
    .kegiatan-row.table-active {
        background: rgba(74, 14, 14, 0.04) !important;
    }
    .kegiatan-row:hover {
        background: rgba(74, 14, 14, 0.02);
    }
</style>
@endpush
