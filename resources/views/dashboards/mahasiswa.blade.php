@extends('layouts.app')

@section('title', 'Dashboard Mahasiswa')

@section('content')
    {{-- Hero Banner --}}
    <div class="sk-hero animate-in">
        <div class="hero-label">Semester Ganjil 2023/2024</div>
        <h2>Selamat datang kembali, {{ explode(' ', $user->name)[0] }}!</h2>
        <p>Selesaikan pengajuan konversi SKS MBKM Anda sebelum batas waktu. Pantau status review secara realtime.</p>
    </div>

    <div class="row g-4">
        {{-- Left Column: Stats + Form --}}
        <div class="col-lg-8">
            {{-- Stat Cards --}}
            <div class="row g-3 mb-4">
                <div class="col-sm-6 animate-in">
                    <div class="sk-stat-card">
                        <div class="sk-stat-icon primary">
                            <i class="bi bi-bank2"></i>
                        </div>
                        <div>
                            <div class="sk-stat-label">Total SKS Dikonversi</div>
                            <div class="sk-stat-value">{{ $totalSks }} SKS</div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 animate-in">
                    <div class="sk-stat-card">
                        <div class="sk-stat-icon {{ $statusInfo['total'] === 0 ? 'primary' : ($statusInfo['approved'] === $statusInfo['total'] && $statusInfo['total'] > 0 ? 'success' : ($statusInfo['rejected'] > 0 && $statusInfo['pending'] === 0 ? 'danger' : 'warning')) }}">
                            <i class="bi {{ $statusInfo['total'] === 0 ? 'bi-inbox' : ($statusInfo['approved'] === $statusInfo['total'] && $statusInfo['total'] > 0 ? 'bi-check-circle-fill' : ($statusInfo['rejected'] > 0 && $statusInfo['pending'] === 0 ? 'bi-x-circle' : 'bi-hourglass-split')) }}"></i>
                        </div>
                        <div>
                            <div class="sk-stat-label">Status Pengajuan</div>
                            <div class="sk-stat-value" style="font-size: 1rem;">
                                @if(!$latestKegiatan)
                                    <span style="color: var(--sk-text-muted);">Belum Ada Pengajuan</span>
                                @elseif($latestKegiatan->status === 'draft')
                                    <span class="sk-badge sk-badge-draft">Draft</span>
                                @elseif($statusInfo['total'] === 0)
                                    <span style="color: var(--sk-text-muted);">Sedang Diproses AI</span>
                                @elseif($statusInfo['approved'] === $statusInfo['total'])
                                    <span style="color: #27ae60; font-weight: 700;">Semua Disetujui ✓</span>
                                @elseif($statusInfo['rejected'] > 0 && $statusInfo['pending'] === 0)
                                    <span style="color: #e74c3c; font-weight: 700;">Ditolak ({{ $statusInfo['rejected'] }})</span>
                                @elseif($statusInfo['approved'] > 0 && $statusInfo['pending'] > 0)
                                    <span style="color: #f39c12; font-weight: 700;">Sebagian Disetujui ({{ $statusInfo['approved'] }}/{{ $statusInfo['total'] }})</span>
                                @else
                                    <span style="color: #8b6914; font-weight: 700;">Menunggu Review ({{ $statusInfo['pending'] }})</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Submission Form --}}
            <div class="sk-card animate-in">
                <div class="sk-card-header">
                    <h5 class="sk-card-title">Form Pengajuan Konversi MBKM</h5>
                    <i class="bi bi-file-earmark-text" style="color: var(--sk-text-muted); font-size: 1.2rem;"></i>
                </div>

                @if(session('success'))
                    <div class="alert alert-success mt-3 mx-3" style="font-size: 0.85rem; border-radius: 10px;">
                        <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
                    </div>
                @endif
                
                @if(session('error') || $errors->any())
                    <div class="alert alert-danger mt-3 mx-3" style="font-size: 0.85rem; border-radius: 10px;">
                        <i class="bi bi-exclamation-triangle me-1"></i> 
                        {{ session('error') ?: 'Terjadi kesalahan pada form. Silakan periksa kembali isian Anda.' }}
                        @if($errors->any())
                            <ul class="mb-0 mt-2 ps-3">
                                @foreach($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                @endif

                <form action="{{ route('mahasiswa.pengajuan.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="sk-form-label" for="nama_program">Nama Program MBKM</label>
                            <select class="form-select sk-form-control" id="nama_program" name="nama_program">
                                <option value="">Pilih Program...</option>
                                <option value="Magang Bersertifikat">Magang Bersertifikat</option>
                                <option value="Studi Independen Bersertifikat">Studi Independen Bersertifikat</option>
                                <option value="Pertukaran Mahasiswa Merdeka">Pertukaran Mahasiswa Merdeka</option>
                                <option value="Kampus Mengajar">Kampus Mengajar</option>
                                <option value="Membangun Desa / KKNT">Membangun Desa / KKNT</option>
                                <option value="Proyek Kemanusiaan">Proyek Kemanusiaan</option>
                                <option value="Kegiatan Wirausaha">Kegiatan Wirausaha</option>
                                <option value="Penelitian / Riset">Penelitian / Riset</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="sk-form-label" for="posisi">Posisi / Peran</label>
                            <input type="text" class="form-control sk-form-control" id="posisi" name="posisi" placeholder="Contoh: UI/UX Designer">
                        </div>
                        <div class="col-md-8">
                            <label class="sk-form-label" for="nama_mitra">Nama Perusahaan / Mitra</label>
                            <input type="text" class="form-control sk-form-control" id="nama_mitra" name="nama_mitra" placeholder="Contoh: PT Teknologi Nusantara Raya">
                        </div>
                        <div class="col-md-4">
                            <label class="sk-form-label" for="jumlah_sks">Jumlah SKS Konversi</label>
                            <input type="number" class="form-control sk-form-control" id="jumlah_sks" name="jumlah_sks" min="1" max="24" placeholder="Contoh: 6">
                        </div>
                        <div class="col-12">
                            <label class="sk-form-label" for="deskripsi_kegiatan">Deskripsi Kegiatan / Silabus</label>
                            <textarea class="form-control sk-form-control" id="deskripsi_kegiatan" name="deskripsi_kegiatan" rows="4" placeholder="Tuliskan deskripsi kegiatan, kompetensi yang dipelajari, atau tempelkan isi logbook/silabus magang Anda..."></textarea>
                        </div>
                        <div class="col-12">
                            <label class="sk-form-label">Unggah Silabus / Logbook (PDF)</label>
                            <div class="upload-area" id="uploadArea" style="border: 2px dashed #d5d0ca; border-radius: 12px; padding: 36px; text-align: center; cursor: pointer; transition: all 0.2s;">
                                <i class="bi bi-cloud-arrow-up" style="font-size: 2.5rem; color: var(--sk-accent-warm); opacity: 0.7;"></i>
                                <p style="margin: 8px 0 0; font-weight: 600; font-size: 0.9rem; color: var(--sk-text);">Klik untuk unggah file</p>
                                <small style="color: var(--sk-text-muted);">Atau seret file ke area ini (Maks. 5MB)</small>
                                <input type="file" name="file" id="fileInput" accept=".pdf" style="display: none;">
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-center gap-3 mt-4">
                        <button type="button" class="btn btn-sk-outline">
                            <i class="bi bi-save me-1"></i> Simpan Draft
                        </button>
                        <button type="submit" class="btn btn-sk-primary" id="btnAjukan" disabled>
                            <i class="bi bi-send me-1"></i> Ajukan Konversi
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Right Column: AI Recommendations --}}
        <div class="col-lg-4">
            <div class="sk-card animate-in">
                <div class="sk-card-header">
                    <h5 class="sk-card-title">
                        <i class="bi bi-stars" style="color: var(--sk-info);"></i> Rekomendasi AI
                    </h5>
                    <a href="#" style="color: var(--sk-accent-warm); font-size: 0.82rem; font-weight: 600; text-decoration: none;">Refresh</a>
                </div>

                <p style="font-size: 0.82rem; color: var(--sk-text-muted); margin-bottom: 16px; line-height: 1.5;">
                    Sistem AI SIKONVER menganalisis silabus Anda dan mencocokkannya dengan kurikulum prodi.
                </p>

                @forelse($recommendations as $rec)
                    @php
                        $score = $rec->ai_similarity_score;
                        $color = $score >= 80 ? '#27ae60' : ($score >= 60 ? '#2980b9' : '#e67e22');
                    @endphp
                    <div class="recommendation-card" style="border-left: 3px solid {{ $color }}; background: rgba({{ $score >= 80 ? '39,174,96' : ($score >= 60 ? '41,128,185' : '230,126,34') }}, 0.03); border-radius: 10px; padding: 14px 16px; margin-bottom: 10px;">
                        <div class="d-flex justify-content-between align-items-start mb-1">
                            <div>
                                <div style="font-weight: 700; font-size: 0.88rem; color: var(--sk-text);">{{ $rec->mataKuliah->nama_mk }}</div>
                                <div style="font-size: 0.75rem; color: var(--sk-text-muted);">Kegiatan: {{ $rec->kegiatanMbkm->posisi ?? '-' }}</div>
                            </div>
                            <span class="sk-badge sk-badge-ai">{{ $rec->mataKuliah->sks }} SKS</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <div style="flex: 1; margin-right: 12px;">
                                <div style="height: 6px; background: #eee; border-radius: 3px; overflow: hidden;">
                                    <div style="height: 100%; width: {{ $score }}%; background: {{ $color }}; border-radius: 3px; transition: width 0.6s ease;"></div>
                                </div>
                            </div>
                            <span style="font-size: 0.78rem; font-weight: 700; color: {{ $color }};">Kecocokan {{ number_format($score, 0) }}%</span>
                        </div>
                    </div>
                @empty
                    <div style="text-align: center; padding: 24px 0; color: var(--sk-text-muted);">
                        <i class="bi bi-inbox" style="font-size: 2rem; opacity: 0.4;"></i>
                        <p style="font-size: 0.85rem; margin-top: 8px;">Belum ada rekomendasi.<br>Submit pengajuan untuk melihat hasil AI.</p>
                    </div>
                @endforelse

                @if($recommendations->count() > 0)
                    <div class="mt-4 text-center">
                        <a href="{{ route('mahasiswa.rekomendasi') }}" class="btn btn-sk-outline w-100" style="font-weight: 600;">
                            Tinjau Semua Rekomendasi
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

@push('styles')
<style>
    .btn-sk-primary:disabled {
        background: #b0a8a0;
        cursor: not-allowed;
        opacity: 0.65;
        transform: none;
        box-shadow: none;
    }
    .btn-sk-primary:disabled:hover {
        background: #b0a8a0;
        transform: none;
        box-shadow: none;
    }
</style>
@endpush

@push('scripts')
<script>
    // ── Form Validation: enable submit only when ALL fields are filled ──
    const requiredFields = ['nama_program', 'posisi', 'nama_mitra', 'jumlah_sks', 'deskripsi_kegiatan'];
    const btnAjukan = document.getElementById('btnAjukan');
    const fileInput = document.getElementById('fileInput');

    function validateForm() {
        let allFilled = true;

        for (const fieldId of requiredFields) {
            const el = document.getElementById(fieldId);
            if (!el || !el.value.trim()) {
                allFilled = false;
                break;
            }
        }

        // Also check file upload
        if (!fileInput || !fileInput.files.length) {
            allFilled = false;
        }

        btnAjukan.disabled = !allFilled;
    }

    // Listen for changes on all required fields
    requiredFields.forEach(fieldId => {
        const el = document.getElementById(fieldId);
        if (el) {
            el.addEventListener('input', validateForm);
            el.addEventListener('change', validateForm);
        }
    });

    // ── File upload area interaction ──
    const uploadArea = document.getElementById('uploadArea');

    if (uploadArea && fileInput) {
        uploadArea.addEventListener('click', () => fileInput.click());

        uploadArea.addEventListener('dragover', (e) => {
            e.preventDefault();
            uploadArea.style.borderColor = '#8b2020';
            uploadArea.style.background = 'rgba(139, 32, 32, 0.03)';
        });

        uploadArea.addEventListener('dragleave', () => {
            uploadArea.style.borderColor = '#d5d0ca';
            uploadArea.style.background = 'transparent';
        });

        uploadArea.addEventListener('drop', (e) => {
            e.preventDefault();
            uploadArea.style.borderColor = '#d5d0ca';
            uploadArea.style.background = 'transparent';
            if (e.dataTransfer.files.length) {
                fileInput.files = e.dataTransfer.files;
                uploadArea.querySelector('p').textContent = e.dataTransfer.files[0].name;
                validateForm();
            }
        });

        fileInput.addEventListener('change', () => {
            if (fileInput.files.length) {
                uploadArea.querySelector('p').textContent = fileInput.files[0].name;
            }
            validateForm();
        });
    }
</script>
@endpush
