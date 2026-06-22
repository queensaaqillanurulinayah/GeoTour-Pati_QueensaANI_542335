<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sampai Jumpa — GeoTour Pati: Temukan Pesona di Setiap Sudut Pati</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.31.0/dist/tabler-icons.min.css"/>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>
        body { overflow-y: auto; }
        .logout-page { min-height: 100vh; background: linear-gradient(135deg, #0d3320, #1a5c2e, #2d7a45); display: flex; align-items: center; justify-content: center; padding: 2rem; }
        .logout-content { max-width: 760px; width: 100%; text-align: center; }
        .logout-icon { width: 80px; height: 80px; background: rgba(255,255,255,.15); border-radius: 24px; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem; font-size: 36px; color: #7ee8a0; }
        h1 { font-size: 2.5rem; font-weight: 700; color: #fff; margin-bottom: 0.5rem; }
        .sub { color: rgba(255,255,255,.75); font-size: 15px; line-height: 1.7; max-width: 520px; margin: 0 auto 2.5rem; }
        .stats-grid { display: grid; grid-template-columns: repeat(4,1fr); gap: 1rem; margin-bottom: 2rem; }
        .stat-card { background: rgba(255,255,255,.12); border: 1px solid rgba(255,255,255,.2); border-radius: 14px; padding: 1.5rem 1rem; }
        .stat-card .num { font-size: 2.8rem; font-weight: 700; color: #7ee8a0; }
        .stat-card .lbl { font-size: 11px; color: rgba(255,255,255,.65); text-transform: uppercase; letter-spacing: 1px; margin-top: 4px; }
        .users-card { background: rgba(255,255,255,.12); border: 1px solid rgba(255,255,255,.2); border-radius: 14px; padding: 1.25rem 2rem; display: inline-flex; align-items: center; gap: 1rem; margin-bottom: 2rem; }
        .users-card .num { font-size: 2.2rem; font-weight: 700; color: #7ee8a0; }
        .users-card .lbl { font-size: 13px; color: rgba(255,255,255,.7); text-align: left; }
        .desc-box { background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.2); border-radius: 14px; padding: 1.5rem 2rem; text-align: left; margin-bottom: 2rem; }
        .desc-box h3 { color: #7ee8a0; font-size: 16px; margin-bottom: 0.75rem; }
        .desc-box p { color: rgba(255,255,255,.8); font-size: 14px; line-height: 1.75; }
        .btn-back { padding: 13px 36px; background: #fff; color: #1a5c2e; border-radius: 10px; font-weight: 700; font-size: 15px; border: none; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; transition: all .2s; }
        .btn-back:hover { background: #f0fdf4; transform: translateY(-2px); }
        @media(max-width:600px){ .stats-grid{ grid-template-columns: repeat(2,1fr); } }
    </style>
</head>
<body>
<div class="logout-page">
    <div class="logout-content">
        <div class="logout-icon"><i class="ti ti-map-pin"></i></div>
        <h1>Terima Kasih!</h1>
        <p class="sub">Anda telah berhasil keluar dari WebGIS Pariwisata Kabupaten Pati. Berikut ringkasan data wisata yang telah terdokumentasikan.</p>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="num">{{ $stats['points'] + $stats['lines'] + $stats['polygons'] }}</div>
                <div class="lbl">Total Feature</div>
            </div>
            <div class="stat-card">
                <div class="num">{{ $stats['points'] }}</div>
                <div class="lbl">Titik Wisata</div>
            </div>
            <div class="stat-card">
                <div class="num">{{ $stats['lines'] }}</div>
                <div class="lbl">Jalur Wisata</div>
            </div>
            <div class="stat-card">
                <div class="num">{{ $stats['polygons'] }}</div>
                <div class="lbl">Kawasan Wisata</div>
            </div>
        </div>

        <div class="users-card">
            <div class="num">{{ $stats['users'] }}</div>
            <div class="lbl"><strong style="color:#fff">Pengguna Terdaftar</strong><br>di sistem WebGIS Pati</div>
        </div>

        <div class="desc-box">
            <h3><i class="ti ti-info-circle"></i> Tentang Pariwisata Kabupaten Pati</h3>
            <p>Kabupaten Pati menawarkan pesona wisata yang beragam dan menarik untuk dijelajahi. Dari panorama alam yang memukau, wisata religi yang sarat nilai sejarah, hingga destinasi rekreasi yang cocok untuk keluarga, setiap sudut Pati menyimpan pengalaman yang unik. WebGIS GeoTour Pati hadir sebagai platform digital yang membantu wisatawan menemukan berbagai destinasi unggulan melalui peta interaktif yang mudah diakses kapan saja dan di mana saja.</p>
        </div>

        <a href="{{ route('login') }}" class="btn-back">
            <i class="ti ti-login"></i> Masuk Kembali
        </a>
    </div>
</div>
</body>
</html>
