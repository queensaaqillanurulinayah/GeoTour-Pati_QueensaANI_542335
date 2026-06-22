<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar — WebGIS Pariwisata Kabupaten Pati</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.31.0/dist/tabler-icons.min.css"/>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>
        body { overflow-y: auto; }
        .landing { min-height: 100vh; background: linear-gradient(135deg, #0d3320 0%, #1a5c2e 40%, #2d7a45 70%, #1a5c2e 100%); display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 2rem; text-align: center; }
        .register-card { background: rgba(255,255,255,.97); border-radius: 16px; padding: 2.5rem; width: 100%; max-width: 420px; box-shadow: 0 20px 60px rgba(0,0,0,.3); text-align: left; }
        .register-card h2 { font-size: 1.4rem; font-weight: 600; color: #1f2937; margin-bottom: 0.25rem; }
        .register-card p { font-size: 13px; color: #9ca3af; margin-bottom: 1.75rem; }
        .form-group { margin-bottom: 1.25rem; }
        .form-label { display: block; font-size: 13px; font-weight: 500; color: #4b5563; margin-bottom: 6px; }
        .form-input { width: 100%; padding: 11px 14px; border: 1.5px solid #dee1e6; border-radius: 10px; font-size: 14px; color: #1f2937; transition: border-color .2s, box-shadow .2s; background: #fff; }
        .form-input:focus { outline: none; border-color: #2d8a4e; box-shadow: 0 0 0 3px rgba(45,138,78,.1); }
        .btn-register { width: 100%; padding: 12px; background: #1a5c2e; color: #fff; border: none; border-radius: 10px; font-size: 14px; font-weight: 600; cursor: pointer; transition: all .2s; display: flex; align-items: center; justify-content: center; gap: 8px; }
        .btn-register:hover { background: #2d8a4e; transform: translateY(-1px); }
        .error-msg { background: #fee2e2; color: #dc2626; border: 1px solid #fecaca; padding: 10px 14px; border-radius: 8px; font-size: 13px; margin-bottom: 1rem; }
        .login-link { margin-top: 1rem; font-size: 13px; color: #9ca3af; text-align: center; }
        .login-link a { color: #1a5c2e; font-weight: 600; text-decoration: none; }
        .login-link a:hover { text-decoration: underline; }
    </style>
</head>
<body>
<div class="landing">
    <div class="register-card">
        <h2>Buat Akun Baru</h2>
        <p>Daftar untuk mengakses WebGIS Pariwisata Kabupaten Pati</p>

        @if ($errors->any())
            <div class="error-msg">
                <i class="ti ti-alert-circle"></i>
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('register.post') }}">
            @csrf
            <div class="form-group">
                <label class="form-label">Nama Lengkap</label>
                <input class="form-input" type="text" name="name"
                       value="{{ old('name') }}" placeholder="Nama Lengkap" required autofocus>
            </div>
            <div class="form-group">
                <label class="form-label">Email</label>
                <input class="form-input" type="email" name="email"
                       value="{{ old('email') }}" placeholder="email@example.com" required>
            </div>
            <div class="form-group">
                <label class="form-label">Kata Sandi</label>
                <input class="form-input" type="password" name="password"
                       placeholder="Minimal 6 karakter" required>
            </div>
            <div class="form-group">
                <label class="form-label">Konfirmasi Kata Sandi</label>
                <input class="form-input" type="password" name="password_confirmation"
                       placeholder="Ulangi kata sandi" required>
            </div>
            <button type="submit" class="btn-register">
                <i class="ti ti-user-plus"></i> Daftar Sekarang
            </button>
        </form>

        <div class="login-link">
            Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
        </div>
    </div>
</div>
</body>
</html>
