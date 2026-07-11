<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login - SIKONVER</title>
    <meta name="description" content="Login ke SIKONVER - Sistem Informasi Konversi SKS MBKM">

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
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            background: #f5f3f0;
        }

        .login-left {
            flex: 1;
            background: linear-gradient(135deg, var(--sk-primary-dark) 0%, var(--sk-primary) 40%, var(--sk-accent) 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 60px;
            position: relative;
            overflow: hidden;
        }

        .login-left::before {
            content: '';
            position: absolute;
            top: -100px;
            right: -100px;
            width: 400px;
            height: 400px;
            background: rgba(255,255,255,0.03);
            border-radius: 50%;
        }

        .login-left::after {
            content: '';
            position: absolute;
            bottom: -80px;
            left: -80px;
            width: 300px;
            height: 300px;
            background: rgba(255,255,255,0.02);
            border-radius: 50%;
        }

        .login-left .brand-logo {
            width: 72px;
            height: 72px;
            background: rgba(255,255,255,0.12);
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: #fff;
            margin-bottom: 24px;
        }

        .login-left h1 {
            color: #fff;
            font-weight: 800;
            font-size: 2.2rem;
            letter-spacing: 2px;
            margin-bottom: 8px;
        }

        .login-left .tagline {
            color: rgba(255,255,255,0.6);
            font-size: 0.9rem;
            text-align: center;
            max-width: 320px;
            line-height: 1.6;
        }

        .login-left .features {
            margin-top: 48px;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .login-left .feature-item {
            display: flex;
            align-items: center;
            gap: 14px;
            color: rgba(255,255,255,0.7);
            font-size: 0.85rem;
        }

        .login-left .feature-icon {
            width: 36px;
            height: 36px;
            background: rgba(255,255,255,0.1);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            flex-shrink: 0;
        }

        .login-right {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
        }

        .login-card h2 {
            font-size: 1.6rem;
            font-weight: 800;
            color: #2c2c2c;
            margin-bottom: 4px;
        }

        .login-card .subtitle {
            color: #6c757d;
            font-size: 0.88rem;
            margin-bottom: 32px;
        }

        .login-card label {
            font-size: 0.82rem;
            font-weight: 600;
            color: #2c2c2c;
            margin-bottom: 6px;
        }

        .login-card .form-control {
            border: 1px solid #e8e5e1;
            border-radius: 10px;
            padding: 12px 16px;
            font-size: 0.88rem;
            font-family: 'Inter', sans-serif;
            transition: all 0.2s;
        }

        .login-card .form-control:focus {
            border-color: var(--sk-accent);
            box-shadow: 0 0 0 3px rgba(74, 14, 14, 0.08);
        }

        .login-card .input-group-text {
            background: #f5f3f0;
            border: 1px solid #e8e5e1;
            border-radius: 10px 0 0 10px;
            color: #6c757d;
        }

        .login-card .input-group .form-control {
            border-radius: 0 10px 10px 0;
        }

        .btn-login {
            background: linear-gradient(135deg, var(--sk-primary), var(--sk-accent));
            border: none;
            color: #fff;
            font-weight: 700;
            font-size: 0.9rem;
            padding: 13px;
            border-radius: 10px;
            width: 100%;
            transition: all 0.25s ease;
            letter-spacing: 0.3px;
        }

        .btn-login:hover {
            background: linear-gradient(135deg, var(--sk-primary-dark), var(--sk-primary));
            color: #fff;
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(74, 14, 14, 0.3);
        }

        .demo-accounts {
            margin-top: 28px;
            padding: 20px;
            background: rgba(74, 14, 14, 0.03);
            border-radius: 12px;
            border: 1px dashed rgba(74, 14, 14, 0.15);
        }

        .demo-accounts h6 {
            font-size: 0.78rem;
            font-weight: 700;
            color: var(--sk-primary);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 12px;
        }

        .demo-account-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid rgba(0,0,0,0.04);
            font-size: 0.8rem;
        }

        .demo-account-item:last-child { border-bottom: none; }

        .demo-account-item .role {
            font-weight: 600;
            color: #2c2c2c;
        }

        .demo-account-item .email {
            color: #6c757d;
            font-family: monospace;
            font-size: 0.78rem;
        }

        .demo-account-item .btn-try {
            background: rgba(74, 14, 14, 0.06);
            border: none;
            color: var(--sk-primary);
            font-size: 0.72rem;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .demo-account-item .btn-try:hover {
            background: var(--sk-primary);
            color: #fff;
        }

        .alert-danger {
            background: rgba(231, 76, 60, 0.08);
            border: 1px solid rgba(231, 76, 60, 0.15);
            color: #c0392b;
            border-radius: 10px;
            font-size: 0.85rem;
            padding: 12px 16px;
        }

        @media (max-width: 991.98px) {
            .login-left { display: none; }
            .login-right { padding: 24px; }
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .login-card { animation: fadeInUp 0.5s ease-out; }
    </style>
</head>
<body>
    {{-- Left Panel --}}
    <div class="login-left">
        <div class="brand-logo">
            <i class="bi bi-mortarboard-fill"></i>
        </div>
        <h1>SIKONVER</h1>
        <p class="tagline">Sistem Informasi Konversi SKS MBKM berbasis AI untuk mencocokkan kompetensi magang dengan mata kuliah.</p>

        <div class="features">
            <div class="feature-item">
                <div class="feature-icon"><i class="bi bi-robot"></i></div>
                <span>AI-Powered Similarity Matching</span>
            </div>
            <div class="feature-item">
                <div class="feature-icon"><i class="bi bi-speedometer2"></i></div>
                <span>Proses Konversi SKS Lebih Cepat</span>
            </div>
            <div class="feature-item">
                <div class="feature-icon"><i class="bi bi-shield-check"></i></div>
                <span>Data-Driven Decision Making</span>
            </div>
        </div>
    </div>

    {{-- Right Panel --}}
    <div class="login-right">
        <div class="login-card">
            <h2>Selamat Datang! 👋</h2>
            <p class="subtitle">Masuk ke akun SIKONVER Anda untuk melanjutkan.</p>

            @if ($errors->any())
                <div class="alert alert-danger mb-3">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" id="loginForm">
                @csrf

                <div class="mb-3">
                    <label for="email">Email</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required autofocus>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="password">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan password" required>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="remember" name="remember">
                        <label class="form-check-label" for="remember" style="font-size: 0.82rem;">Ingat saya</label>
                    </div>
                </div>

                <button type="submit" class="btn btn-login">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Masuk
                </button>
            </form>

            {{-- Demo Accounts --}}
            <div class="demo-accounts">
                <h6><i class="bi bi-info-circle me-1"></i> Demo Accounts</h6>
                <div class="demo-account-item">
                    <span class="role">Mahasiswa</span>
                    <span class="email">budi@sikonver.test</span>
                    <button class="btn-try" onclick="fillLogin('budi@sikonver.test')">Coba</button>
                </div>
                <div class="demo-account-item">
                    <span class="role">Kaprodi</span>
                    <span class="email">kaprodi@sikonver.test</span>
                    <button class="btn-try" onclick="fillLogin('kaprodi@sikonver.test')">Coba</button>
                </div>
                <div class="demo-account-item">
                    <span class="role">Admin</span>
                    <span class="email">admin@sikonver.test</span>
                    <button class="btn-try" onclick="fillLogin('admin@sikonver.test')">Coba</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function fillLogin(email) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = 'password';
            document.getElementById('email').focus();
        }
    </script>
</body>
</html>
