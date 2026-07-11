# SIKONVER — Dokumentasi Tech Stack

> **SIKONVER** (Sistem Informasi Konversi SKS) adalah aplikasi web berbasis AI untuk memetakan kesetaraan kompetensi kegiatan MBKM (Merdeka Belajar Kampus Merdeka) terhadap Capaian Pembelajaran Lulusan (CPL) mata kuliah secara otomatis menggunakan teknologi NLP (Natural Language Processing).

---

## 1. Ringkasan Teknologi

| Lapisan | Teknologi | Versi | Fungsi |
|---------|-----------|-------|--------|
| **Bahasa Pemrograman** | PHP | 8.4.11 | Server-side logic |
| **Framework Backend** | Laravel | 13.19.0 | MVC architecture, routing, ORM, middleware |
| **Database** | MySQL | 8.0.30 | Penyimpanan data relasional |
| **Frontend Framework** | Bootstrap | 5.3.3 (CDN) | Responsive UI components |
| **Icon Library** | Bootstrap Icons | 1.11.3 (CDN) | UI iconography |
| **Typography** | Google Fonts (Inter) | — | Modern web typography |
| **Template Engine** | Laravel Blade | — | Server-side rendering (SSR) |
| **AI / NLP Engine** | Google Gemini API | 1.5 Flash | Semantic similarity scoring |
| **PDF Parser** | smalot/pdfparser | 2.12.5 | Ekstraksi teks dari dokumen PDF |
| **Web Server (Dev)** | Laragon | — | Local development environment (Apache + MySQL) |

---

## 2. Arsitektur Aplikasi

```
┌──────────────────────────────────────────────────────────────────┐
│                        CLIENT (Browser)                          │
│                                                                  │
│   HTML/CSS/JS ← Bootstrap 5.3 CDN + Bootstrap Icons + Inter     │
│   Server-Side Rendered via Laravel Blade                         │
└──────────────────────────┬───────────────────────────────────────┘
                           │ HTTP Request
                           ▼
┌──────────────────────────────────────────────────────────────────┐
│                     LARAVEL 13 (Backend)                          │
│                                                                  │
│  ┌─────────────┐  ┌──────────────┐  ┌────────────────────────┐  │
│  │   Routes     │  │  Middleware   │  │   Controllers          │  │
│  │  (web.php)   │→│ RoleMiddleware│→│  - DashboardController  │  │
│  │              │  │  (RBAC)      │  │  - LoginController     │  │
│  │              │  │              │  │  - PengajuanController  │  │
│  │              │  │              │  │  - ReviewController     │  │
│  └─────────────┘  └──────────────┘  └───────────┬────────────┘  │
│                                                  │               │
│  ┌───────────────────────────┐  ┌────────────────▼────────────┐ │
│  │   Services                │  │   Eloquent ORM (Models)     │ │
│  │  - AiSimilarityService   │  │  - User                     │ │
│  │    (Gemini API Client)    │  │  - MataKuliah               │ │
│  │  - smalot/pdfparser       │  │  - KegiatanMbkm             │ │
│  │    (PDF Text Extraction)  │  │  - PengajuanKonversi        │ │
│  └──────────┬────────────────┘  └──────────────┬──────────────┘ │
│             │                                   │                │
└─────────────┼───────────────────────────────────┼────────────────┘
              │ HTTPS                             │ SQL
              ▼                                   ▼
┌──────────────────────┐             ┌──────────────────────┐
│  Google Gemini API   │             │   MySQL 8.0          │
│  (generativelanguage │             │   Database: sikonver  │
│   .googleapis.com)   │             │                      │
└──────────────────────┘             └──────────────────────┘
```

---

## 3. Detail Per Lapisan

### 3.1 Backend — Laravel 13

| Komponen | File | Keterangan |
|----------|------|------------|
| **Routing** | `routes/web.php` | Role-based route groups (`mahasiswa.*`, `kaprodi.*`, `admin.*`) |
| **Middleware** | `app/Http/Middleware/RoleMiddleware.php` | RBAC gate berdasarkan kolom `role` di tabel `users` |
| **Controllers** | `app/Http/Controllers/` | 4 controller: Auth, Dashboard, Pengajuan (Mahasiswa), Review (Kaprodi) |
| **Models** | `app/Models/` | 4 Eloquent models dengan relationships (`belongsTo`, `hasMany`) |
| **Services** | `app/Services/AiSimilarityService.php` | HTTP client ke Gemini API + prompt engineering |
| **Migrations** | `database/migrations/` | 6 migration files (users, cache, jobs, mata_kuliah, kegiatan_mbkm, pengajuan_konversi) |
| **Seeders** | `database/seeders/DatabaseSeeder.php` | Demo data: 5 users, 6 MK, 3 kegiatan MBKM, 5 pengajuan konversi |

### 3.2 Frontend — Blade + Bootstrap 5

| Komponen | Teknologi | Keterangan |
|----------|-----------|------------|
| **Rendering** | Laravel Blade (SSR) | Tidak menggunakan SPA/React/Vue — murni server-side rendering |
| **CSS Framework** | Bootstrap 5.3.3 via CDN | Grid system, components, utilities |
| **Custom CSS** | Vanilla CSS (dalam `app.blade.php`) | Design system kustom: CSS variables, gradients, animations |
| **Icons** | Bootstrap Icons 1.11.3 via CDN | Icon library |
| **Font** | Google Fonts (Inter) | Weight: 300–800 |
| **Layout** | Master layout + component | `layouts/app.blade.php` → `components/sidebar.blade.php` |

> **Catatan**: Proyek ini **tidak menggunakan Tailwind CSS**, Vite bundler, maupun JavaScript framework (React/Vue). Seluruh UI dibangun dengan Blade template + Bootstrap 5 CDN + Vanilla CSS/JS.

### 3.3 Database — MySQL 8.0

**Entity Relationship Diagram (ERD):**

```mermaid
erDiagram
    users ||--o{ kegiatan_mbkm : "1:N (has many)"
    kegiatan_mbkm ||--o{ pengajuan_konversi : "1:N (has many)"
    mata_kuliah ||--o{ pengajuan_konversi : "1:N (has many)"
    users ||--o{ pengajuan_konversi : "1:N (approved_by)"

    users {
        bigint id PK
        string name
        string email UK
        string password
        enum role "mahasiswa|kaprodi|admin"
        string nim "nullable"
        string program_studi "nullable"
    }

    mata_kuliah {
        bigint id PK
        string kode_mk UK
        string nama_mk
        integer sks
        string program_studi
        text deskripsi_cpl "CPL dari RPS"
    }

    kegiatan_mbkm {
        bigint id PK
        bigint user_id FK
        string nama_program
        string nama_mitra
        string posisi
        integer jumlah_sks
        text deskripsi_kegiatan
        string file_path "nullable"
        enum status "draft|submitted"
    }

    pengajuan_konversi {
        bigint id PK
        bigint kegiatan_mbkm_id FK
        bigint mata_kuliah_id FK
        decimal ai_similarity_score "0-100"
        enum status_approval "pending|approved|rejected"
        text catatan_kaprodi "nullable"
        bigint approved_by FK "nullable"
        timestamp approved_at "nullable"
    }
```

### 3.4 AI / NLP Engine — Google Gemini API

| Parameter | Nilai |
|-----------|-------|
| **Model** | `gemini-1.5-flash` |
| **Endpoint** | `https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent` |
| **Temperature** | `0.2` (low — untuk konsistensi output) |
| **Response Format** | `application/json` (enforced via `responseMimeType`) |
| **Autentikasi** | API Key (disimpan di `.env` sebagai `GEMINI_API_KEY`) |
| **Teknik** | AI-Assisted Semantic Matching dengan Prompt Engineering |

**Prompt Template:**

```
Kamu adalah sistem pakar akademik pencocokan kompetensi.
Bandingkan Kompetensi Kegiatan MBKM Mahasiswa (Teks A)
dengan Capaian Pembelajaran Lulusan (CPL) Mata Kuliah (Teks B).

Teks A: "{extracted_pdf_text + deskripsi_kegiatan}"
Teks B: "{deskripsi_cpl}"

→ Output: {"score": 0-100, "alasan": "..."}
```

### 3.5 PDF Processing — smalot/pdfparser

| Parameter | Nilai |
|-----------|-------|
| **Package** | `smalot/pdfparser` v2.12.5 |
| **Fungsi** | Mengekstrak seluruh teks dari halaman PDF yang diunggah mahasiswa |
| **Max File Size** | 5 MB (divalidasi di controller) |
| **Format** | Hanya `.pdf` |
| **Penyimpanan** | `storage/app/public/pengajuan_mbkm/` |

---

## 4. Alur Kerja Sistem (Workflow)

```mermaid
sequenceDiagram
    participant M as Mahasiswa
    participant S as Server (Laravel)
    participant PDF as PDF Parser
    participant AI as Gemini API
    participant DB as MySQL
    participant K as Kaprodi

    M->>S: Upload form + file PDF
    S->>PDF: Ekstrak teks dari PDF
    PDF-->>S: Raw text content
    S->>DB: Simpan kegiatan_mbkm + file
    
    loop Untuk setiap Mata Kuliah
        S->>AI: Kirim prompt (teks PDF vs CPL)
        AI-->>S: {score: 85, alasan: "..."}
    end
    
    S->>DB: Simpan top 5 pengajuan_konversi
    S-->>M: Redirect + tampilkan rekomendasi AI
    
    K->>S: Buka halaman review
    S->>DB: Ambil data pengajuan + skor AI
    S-->>K: Tampilkan tabel perbandingan
    K->>S: Approve / Reject + catatan
    S->>DB: Update status_approval
    S-->>K: Konfirmasi sukses
```

---

## 5. Keamanan & Akses Kontrol

| Mekanisme | Implementasi |
|-----------|-------------|
| **Autentikasi** | Laravel built-in Auth (bcrypt hashing, 12 rounds) |
| **Otorisasi (RBAC)** | Custom `RoleMiddleware` — 3 role: `mahasiswa`, `kaprodi`, `admin` |
| **CSRF Protection** | Token `@csrf` di setiap form POST |
| **Session** | Database-backed sessions (`session_driver=database`) |
| **File Validation** | Server-side: `mimes:pdf`, `max:5120` |
| **API Key** | Disimpan di `.env` (tidak di-commit ke Git) |

---

## 6. Environment & Deployment

| Komponen | Development | Production (Recommended) |
|----------|-------------|--------------------------|
| **Web Server** | Laragon (Apache) | Nginx / Apache |
| **PHP** | 8.4.11 | ≥ 8.3 |
| **Database** | MySQL 8.0.30 (Laragon) | MySQL 8.x / MariaDB 10.x |
| **Storage** | Local filesystem | Cloud Storage (S3) |
| **OS** | Windows 11 | Ubuntu 22.04 LTS |

---

## 7. Dependency Tree

```
SIKONVER
├── laravel/framework ^13.8        → Core framework
├── laravel/tinker ^3.0            → REPL debugging
├── smalot/pdfparser ^2.12         → PDF text extraction
├── (CDN) Bootstrap 5.3.3          → CSS framework
├── (CDN) Bootstrap Icons 1.11.3   → Icon library
├── (CDN) Google Fonts (Inter)     → Typography
└── (API) Google Gemini 1.5 Flash  → AI/NLP engine
```
