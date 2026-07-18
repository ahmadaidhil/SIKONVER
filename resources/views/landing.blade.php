<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIKONVER - Sistem Informasi Konversi SKS Berbasis AI</title>
    <meta name="description" content="Platform cerdas untuk memetakan dan mengonversi SKS kegiatan MBKM secara otomatis menggunakan teknologi NLP.">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --sk-primary: #4a0e0e;
            --sk-primary-dark: #2d0808;
            --sk-primary-light: #6b1515;
            --sk-accent: #8b2020;
            --sk-bg-light: #f5f3f0;
            --sk-text: #2c2c2c;
            --sk-text-muted: #6c757d;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--sk-bg-light);
            color: var(--sk-text);
            overflow-x: hidden;
        }

        /* Navbar */
        .navbar {
            background: rgba(245, 243, 240, 0.85);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(74, 14, 14, 0.05);
            padding: 15px 0;
        }

        .navbar-brand {
            font-weight: 800;
            color: var(--sk-primary);
            font-size: 1.4rem;
            letter-spacing: 1px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .navbar-brand i {
            font-size: 1.6rem;
            color: var(--sk-accent);
        }

        .btn-nav {
            background: linear-gradient(135deg, var(--sk-primary), var(--sk-accent));
            color: white;
            font-weight: 600;
            padding: 8px 24px;
            border-radius: 8px;
            transition: all 0.3s ease;
            border: none;
        }
        
        .btn-nav:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(139, 32, 32, 0.3);
            color: white;
        }

        /* Hero Section */
        .hero {
            position: relative;
            padding: 120px 0 80px;
            background: linear-gradient(135deg, var(--sk-primary-dark) 0%, var(--sk-primary) 40%, var(--sk-accent) 100%);
            color: white;
            min-height: 80vh;
            display: flex;
            align-items: center;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: -20%;
            right: -10%;
            width: 600px;
            height: 600px;
            background: rgba(255, 255, 255, 0.04);
            border-radius: 50%;
            filter: blur(40px);
        }

        .hero::after {
            content: '';
            position: absolute;
            bottom: -15%;
            left: -5%;
            width: 400px;
            height: 400px;
            background: rgba(255, 255, 255, 0.03);
            border-radius: 50%;
            filter: blur(20px);
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 24px;
            letter-spacing: -1px;
            animation: fadeInUp 0.8s ease-out;
        }

        .hero-subtitle {
            font-size: 1.15rem;
            font-weight: 300;
            line-height: 1.6;
            margin-bottom: 40px;
            color: rgba(255, 255, 255, 0.85);
            max-width: 90%;
            animation: fadeInUp 1s ease-out;
        }

        .hero-cta {
            animation: fadeInUp 1.2s ease-out;
        }
        
        .btn-cta {
            background: white;
            color: var(--sk-primary);
            font-weight: 700;
            font-size: 1.1rem;
            padding: 14px 32px;
            border-radius: 12px;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }
        
        .btn-cta:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            color: var(--sk-accent);
        }

        .hero-image-wrapper {
            position: relative;
            z-index: 2;
            animation: float 6s ease-in-out infinite;
        }

        .hero-glass-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 24px;
            padding: 30px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
        }

        /* Features Section */
        .features {
            padding: 100px 0;
            background: var(--sk-bg-light);
        }

        .section-title {
            text-align: center;
            font-weight: 800;
            font-size: 2.2rem;
            color: var(--sk-primary);
            margin-bottom: 16px;
        }

        .section-subtitle {
            text-align: center;
            color: var(--sk-text-muted);
            font-size: 1.1rem;
            max-width: 600px;
            margin: 0 auto 60px;
        }

        .feature-card {
            background: white;
            border-radius: 20px;
            padding: 40px 30px;
            text-align: center;
            transition: all 0.4s ease;
            border: 1px solid rgba(0,0,0,0.03);
            height: 100%;
            position: relative;
            overflow: hidden;
        }
        
        .feature-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--sk-primary), var(--sk-accent));
            transform: scaleX(0);
            transition: transform 0.4s ease;
            transform-origin: left;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(74, 14, 14, 0.08);
        }
        
        .feature-card:hover::before {
            transform: scaleX(1);
        }

        .feature-icon-wrapper {
            width: 80px;
            height: 80px;
            background: rgba(139, 32, 32, 0.08);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
            color: var(--sk-accent);
            font-size: 2rem;
            transition: all 0.3s ease;
        }
        
        .feature-card:hover .feature-icon-wrapper {
            background: var(--sk-accent);
            color: white;
            transform: rotate(5deg) scale(1.1);
        }

        .feature-title {
            font-weight: 700;
            font-size: 1.3rem;
            margin-bottom: 16px;
            color: var(--sk-text);
        }

        .feature-desc {
            color: var(--sk-text-muted);
            font-size: 0.95rem;
            line-height: 1.6;
        }

        /* Footer */
        .footer {
            background: var(--sk-primary-dark);
            color: rgba(255, 255, 255, 0.7);
            padding: 40px 0 20px;
            text-align: center;
        }

        /* Animations */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
            100% { transform: translateY(0px); }
        }
        
        @media (max-width: 991.98px) {
            .hero-title { font-size: 2.5rem; }
            .hero { padding: 100px 0 60px; text-align: center; }
            .hero-subtitle { margin: 0 auto 30px; }
            .hero-image-wrapper { margin-top: 50px; }
        }
    </style>
</head>
<body>

    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">
                <i class="bi bi-mortarboard-fill"></i> SIKONVER
            </a>
            
            <div class="ms-auto">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-nav">
                        Dashboard <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-nav">
                        Login <i class="bi bi-box-arrow-in-right ms-1"></i>
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    {{-- Hero Section --}}
    <section class="hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="hero-title">Konversi SKS Cerdas Berbasis AI</h1>
                    <p class="hero-subtitle">
                        Platform inovatif yang menggunakan Natural Language Processing untuk mencocokkan kompetensi kegiatan MBKM Anda dengan Capaian Pembelajaran Mata Kuliah (CPMK) secara otomatis dan akurat.
                    </p>
                    <div class="hero-cta">
                        @auth
                            <a href="{{ route('dashboard') }}" class="btn-cta">
                                Buka Dashboard <i class="bi bi-arrow-right"></i>
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn-cta">
                                Mulai Sekarang <i class="bi bi-rocket-takeoff"></i>
                            </a>
                        @endauth
                    </div>
                </div>
                
                <div class="col-lg-5 offset-lg-1 d-none d-lg-block">
                    <div class="hero-image-wrapper">
                        <div class="hero-glass-card">
                            <div class="d-flex align-items-center gap-3 mb-4">
                                <div style="width: 45px; height: 45px; background: rgba(255,255,255,0.2); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
                                    <i class="bi bi-robot"></i>
                                </div>
                                <div>
                                    <div style="font-weight: 700; font-size: 1.1rem;">Analisis AI Selesai</div>
                                    <div style="font-size: 0.85rem; opacity: 0.8;">Pemetaan silabus vs CPMK</div>
                                </div>
                            </div>
                            
                            <div style="background: rgba(255,255,255,0.05); padding: 15px; border-radius: 12px; margin-bottom: 12px; border: 1px solid rgba(255,255,255,0.1);">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span style="font-weight: 600; font-size: 0.9rem;">Pemrograman Web Lanjut</span>
                                    <span style="background: #27ae60; padding: 3px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 700;">92% Match</span>
                                </div>
                                <div style="height: 6px; background: rgba(255,255,255,0.1); border-radius: 3px; overflow: hidden;">
                                    <div style="width: 92%; height: 100%; background: #27ae60;"></div>
                                </div>
                            </div>
                            
                            <div style="background: rgba(255,255,255,0.05); padding: 15px; border-radius: 12px; border: 1px solid rgba(255,255,255,0.1);">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span style="font-weight: 600; font-size: 0.9rem;">Desain Antarmuka</span>
                                    <span style="background: #f39c12; padding: 3px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 700;">78% Match</span>
                                </div>
                                <div style="height: 6px; background: rgba(255,255,255,0.1); border-radius: 3px; overflow: hidden;">
                                    <div style="width: 78%; height: 100%; background: #f39c12;"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Features Section --}}
    <section class="features">
        <div class="container">
            <h2 class="section-title">Fitur Unggulan</h2>
            <p class="section-subtitle">Membangun ekosistem konversi SKS yang transparan, cepat, dan berbasis data untuk mendukung program Kampus Merdeka.</p>
            
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon-wrapper">
                            <i class="bi bi-cpu"></i>
                        </div>
                        <h3 class="feature-title">NLP Matching</h3>
                        <p class="feature-desc">Menganalisis kemiripan semantik antara logbook magang mahasiswa dengan deskripsi CPMK mata kuliah menggunakan teknologi AI terkini.</p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon-wrapper">
                            <i class="bi bi-lightning-charge"></i>
                        </div>
                        <h3 class="feature-title">Review Cepat Kaprodi</h3>
                        <p class="feature-desc">Panel khusus bagi Kaprodi untuk melakukan peninjauan side-by-side dengan rekomendasi AI, mempercepat proses persetujuan.</p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon-wrapper">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <h3 class="feature-title">Otomatisasi & Validasi</h3>
                        <p class="feature-desc">Sistem terpusat yang memvalidasi setiap pengajuan dan menyimpan rekam jejak persetujuan untuk akuntabilitas akademik.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="footer">
        <div class="container">
            <div class="mb-3">
                <i class="bi bi-mortarboard-fill" style="font-size: 1.5rem; color: rgba(255,255,255,0.5);"></i>
            </div>
            <p class="mb-0" style="font-size: 0.9rem;">&copy; {{ date('Y') }} SIKONVER. Sistem Informasi Konversi SKS Berbasis AI.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
