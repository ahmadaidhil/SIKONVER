# Product Requirements Document (PRD)
**Project Name:** SIKONVER (Sistem Informasi Konversi SKS)
**Category:** Sistem Informasi Manajemen Pendidikan (Kompetisi ITDP)

## 1. Project Overview
SIKONVER adalah platform pendukung keputusan berbasis Data-Driven dan AI untuk memecahkan masalah birokrasi konversi SKS pada program Merdeka Belajar Kampus Merdeka (MBKM). Sistem ini menggunakan Natural Language Processing (LLM API) untuk mencocokkan kompetensi dari silabus magang mahasiswa dengan Capaian Pembelajaran Mata Kuliah (CPMK) dari mata kuliah di kampus secara otomatis.

## 2. Tech Stack
- **Backend:** Laravel (Latest Version)
- **Frontend:** Blade Templates, Bootstrap 5 (CDN), Vanilla JavaScript/jQuery (minimalist)
- **Database:** MySQL
- **AI Engine:** OpenAI API atau Gemini API (via HTTP Request untuk menghitung persentase Semantic Similarity)
- **PDF Generator:** barryvdh/laravel-dompdf (untuk cetak SK)

## 3. User Roles & Core Features
Sistem memiliki 3 aktor utama (Role-Based Access Control):

### A. Mahasiswa (Student)
- **Dashboard:** Melihat ringkasan total SKS yang telah dikonversi dan status pengajuan.
- **Form Pengajuan:** Menginput data kegiatan MBKM (Nama Mitra, Posisi) dan menempelkan teks *logbook*/silabus magang.
- **AI Preview:** Melihat rekomendasi awal hasil *mapping* AI (Mata Kuliah apa saja yang relevan beserta persentase kecocokannya).

### B. Dosen Wali / Kaprodi (Head of Program)
- **Dashboard:** Melihat antrean pengajuan konversi dari mahasiswa.
- **Review Panel:** Antarmuka *side-by-side* yang membandingkan teks Silabus Mahasiswa vs teks CPMK Mata Kuliah.
- **Decision Engine:** Melihat skor AI (misal: 85%), lalu mengambil keputusan akhir: **Approve**, **Reject**, atau **Edit** konversi.

### C. Admin Fakultas (System Administrator)
- **Master Data:** Mengelola (CRUD) data Mata Kuliah dan teks deskripsi CPMK.
- **User Management:** Mengelola akun Mahasiswa dan Dosen.
- **Report & Export:** Meng-ekspor data pengajuan yang telah di-*Approve* menjadi dokumen PDF (Draft SK Konversi).

## 4. Database Schema (Core Tables)

1. **users**
   - id, name, email, password, role (enum: mahasiswa, kaprodi, admin)

2. **mata_kuliah** (Master Data)
   - id, kode_mk, nama_mk, sks, deskripsi_cpmk (text)

3. **kegiatan_mbkm** (Data Input Mahasiswa)
   - id, user_id (FK), nama_mitra, posisi, deskripsi_kegiatan (text), status (enum: draft, submitted)

4. **pengajuan_konversi** (Tabel Relasi/Hasil)
   - id, kegiatan_mbkm_id (FK), mata_kuliah_id (FK)
   - ai_similarity_score (integer/float)
   - status_approval (enum: pending, approved, rejected)
   - catatan_kaprodi (text, nullable)

## 5. AI Similarity Logic (Proof of Concept Flow)
1. Mahasiswa melakukan *submit* `deskripsi_kegiatan`.
2. Laravel *Backend* melakukan *looping* ke tabel `mata_kuliah` untuk mengambil `deskripsi_cpmk`.
3. Laravel menembak API LLM dengan *prompt*: "Bandingkan Teks A (Magang) dan Teks B (CPMK Mata Kuliah). Berapa persentase kemiripan kompetensinya? Jawab HANYA dengan angka."
4. Hasil angka tersebut disimpan ke kolom `ai_similarity_score` di tabel `pengajuan_konversi`.

## 6. UI/UX Guidelines
- **Framework:** Wajib menggunakan Bootstrap 5 (tidak menggunakan Tailwind).
- **Styling:** Bersih, profesional, bernuansa akademik. Menggunakan status *badge* yang jelas (Hijau=Approved, Kuning=Pending, Merah=Rejected, Ungu=AI Score).
- **Responsiveness:** Wajib *mobile-friendly*, terutama pada halaman *dashboard* Mahasiswa. Tabel perbandingan di halaman Kaprodi harus bisa di-*scroll* secara horizontal pada layar kecil.