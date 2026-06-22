<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — WebGIS Pariwisata Kabupaten Pati</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.31.0/dist/tabler-icons.min.css"/>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>
        body { overflow-y: auto; }
        .landing { min-height: 100vh; background: linear-gradient(135deg, #0d3320 0%, #1a5c2e 40%, #2d7a45 70%, #1a5c2e 100%); display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 2rem; text-align: center; }
        .landing-badge { background: rgba(255,255,255,.15); border: 1px solid rgba(255,255,255,.3); color: #fff; font-size: 12px; letter-spacing: 2px; text-transform: uppercase; padding: 6px 18px; border-radius: 50px; margin-bottom: 1.5rem; display: inline-block; }
        .landing-title { font-size: clamp(2rem,5vw,3.2rem); font-weight: 700; color: #fff; line-height: 1.15; margin-bottom: 1rem; }
        .landing-title span { color: #7ee8a0; }
        .landing-subtitle { font-size: 1.05rem; color: rgba(255,255,255,.75); max-width: 500px; line-height: 1.7; margin-bottom: 2.5rem; }
        .landing-stats { display: flex; gap: 2rem; margin-bottom: 3rem; flex-wrap: wrap; justify-content: center; }
        .stat-item .stat-num { font-size: 2rem; font-weight: 700; color: #7ee8a0; }
        .stat-item .stat-label { font-size: 12px; color: rgba(255,255,255,.6); text-transform: uppercase; letter-spacing: 1px; }
        .login-card { background: rgba(255,255,255,.97); border-radius: 16px; padding: 2.5rem; width: 100%; max-width: 420px; box-shadow: 0 20px 60px rgba(0,0,0,.3); text-align: left; }
        .login-card h2 { font-size: 1.4rem; font-weight: 600; color: #1f2937; margin-bottom: 0.25rem; }
        .login-card p { font-size: 13px; color: #9ca3af; margin-bottom: 1.75rem; }
        .form-group { margin-bottom: 1.25rem; }
        .form-label { display: block; font-size: 13px; font-weight: 500; color: #4b5563; margin-bottom: 6px; }
        .form-input { width: 100%; padding: 11px 14px; border: 1.5px solid #dee1e6; border-radius: 10px; font-size: 14px; color: #1f2937; transition: border-color .2s, box-shadow .2s; background: #fff; }
        .form-input:focus { outline: none; border-color: #2d8a4e; box-shadow: 0 0 0 3px rgba(45,138,78,.1); }
        .btn-login { width: 100%; padding: 12px; background: #1a5c2e; color: #fff; border: none; border-radius: 10px; font-size: 14px; font-weight: 600; cursor: pointer; transition: all .2s; display: flex; align-items: center; justify-content: center; gap: 8px; }
        .btn-login:hover { background: #2d8a4e; transform: translateY(-1px); }
        .error-msg { background: #fee2e2; color: #dc2626; border: 1px solid #fecaca; padding: 10px 14px; border-radius: 8px; font-size: 13px; margin-bottom: 1rem; }
        .demo-hint { margin-top: 1rem; font-size: 12px; color: #9ca3af; text-align: center; }
        .demo-hint b { color: #4b5563; }
    </style>
</head>
<body>
<div class="landing">
    <div class="landing-badge">🏞️ Eksplorasi Pesona Kabupaten Pati</div>
    <h1 class="landing-title">GeoTour Pati: Temukan Pesona di Setiap Sudut Pati<br><span>Eksplorasi Destinasi, Temukan Pengalaman</span></h1>
    <p class="landing-subtitle">Jelajahi berbagai destinasi wisata unggulan Kabupaten Pati secara interaktif lengkap dengan informasi lokasi, fasilitas, dan rute perjalanan.</p>

    <div class="landing-stats">
        <div class="stat-item">
            <div class="stat-num">{{ $stats['points'] }}</div>
            <div class="stat-label">Titik Wisata</div>
        </div>
        <div class="stat-item">
            <div class="stat-num">{{ $stats['lines'] }}</div>
            <div class="stat-label">Jalur Wisata</div>
        </div>
        <div class="stat-item">
            <div class="stat-num">{{ $stats['polygons'] }}</div>
            <div class="stat-label">Kawasan Wisata</div>
        </div>
        <div class="stat-item">
            <div class="stat-num">{{ $stats['users'] }}</div>
            <div class="stat-label">Pengguna</div>
        </div>
    </div>

    <div class="login-card">
        <h2>Masuk ke Sistem</h2>
        <p>Masukkan akun Anda untuk mengakses peta wisata</p>

        @if ($errors->any())
            <div class="error-msg">
                <i class="ti ti-alert-circle"></i>
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.post') }}">
            @csrf
            <div class="form-group">
                <label class="form-label">Email</label>
                <input class="form-input" type="email" name="email"
                       value="{{ old('email') }}" placeholder="admin@pati.go.id" required autofocus>
            </div>
            <div class="form-group">
                <label class="form-label">Kata Sandi</label>
                <input class="form-input" type="password" name="password" placeholder="••••••••" required>
            </div>
            <div class="form-group" style="display:flex;align-items:center;gap:8px">
                <input type="checkbox" name="remember" id="remember" style="width:auto">
                <label for="remember" style="font-size:13px;color:#4b5563;margin:0">Ingat saya</label>
            </div>
            <button type="submit" class="btn-login">
                <i class="ti ti-login"></i> Masuk
            </button>
        </form>

    <div class="login-demo" style="margin-top:.75rem">
    Belum punya akun?
    <a href="{{ route('register') }}" style="color:#1a5c2e;font-weight:600;text-decoration:none">
        Daftar di sini
    </a>
</div>
</div>
</body>
</html>
