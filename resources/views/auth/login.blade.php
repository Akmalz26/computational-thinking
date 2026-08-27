<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login — CT-LRS</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #1e3a5f 0%, #0f2440 50%, #2563eb 100%);
            display: flex; align-items: center; justify-content: center;
        }
        .login-wrapper { width: 100%; max-width: 440px; padding: 20px; }
        .login-card {
            background: rgba(255,255,255,.97);
            border-radius: 20px;
            box-shadow: 0 25px 60px rgba(0,0,0,.4);
            overflow: hidden;
        }
        .login-header {
            background: linear-gradient(135deg, #1e3a5f, #2563eb);
            padding: 36px 32px 28px;
            text-align: center;
        }
        .login-header .brand-icon { font-size: 3rem; color: #fff; margin-bottom: 8px; }
        .login-header h1 { color: #fff; font-size: 1.6rem; font-weight: 800; margin: 0; letter-spacing: .5px; }
        .login-header p { color: rgba(255,255,255,.75); font-size: .85rem; margin: 4px 0 0; }
        .login-body { padding: 32px; }
        .form-label { font-weight: 600; font-size: .9rem; color: #374151; }
        .form-control { border-radius: 10px; padding: 12px 14px; border: 1.5px solid #e5e7eb; font-size: .95rem; transition: border-color .2s, box-shadow .2s; }
        .form-control:focus { border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37,99,235,.15); outline: none; }
        .input-group-text { background: #f9fafb; border: 1.5px solid #e5e7eb; border-radius: 10px 0 0 10px; color: #6b7280; }
        .btn-login {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            border: none; border-radius: 10px; color: #fff;
            font-weight: 700; font-size: 1rem; padding: 13px;
            width: 100%; transition: transform .2s, box-shadow .2s;
            letter-spacing: .3px;
        }
        .btn-login:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(37,99,235,.4); }
        .footer-note { text-align: center; color: rgba(255,255,255,.55); font-size: .8rem; margin-top: 20px; }
        .invalid-feedback { font-size: .82rem; }
    </style>
</head>
<body>
<div class="login-wrapper">
    <div class="login-card">
        <div class="login-header">
            <div class="brand-icon"><i class="fas fa-brain"></i></div>
            <h1>CT-LRS</h1>
            <p>Sistem Rekomendasi Strategi Pembelajaran CT</p>
        </div>
        <div class="login-body">
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-4">
                    <label for="username" class="form-label">Username</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                        <input id="username" type="text" name="username"
                               class="form-control @error('username') is-invalid @enderror"
                               value="{{ old('username') }}"
                               placeholder="Masukkan username"
                               autocomplete="username" autofocus required>
                    </div>
                    @error('username')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-4">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                        <input id="password" type="password" name="password"
                               class="form-control @error('password') is-invalid @enderror"
                               placeholder="Masukkan password"
                               autocomplete="current-password" required>
                    </div>
                    @error('password')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-4 d-flex align-items-center">
                    <input class="form-check-input me-2" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label small text-muted" for="remember">Ingat saya</label>
                </div>
                <button type="submit" class="btn btn-login">
                    <i class="fas fa-sign-in-alt me-2"></i>Masuk ke Sistem
                </button>
            </form>
        </div>
    </div>
    <p class="footer-note">
        Sistem Klasifikasi Computational Thinking - Nadya &copy; {{ date('Y') }}
    </p>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
