<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>GeoTour Pati: Temukan Pesona di Setiap Sudut Pati</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; font-size: 12px; color: #1f2937; padding: 20px; }

        .header { text-align: center; margin-bottom: 20px; border-bottom: 3px solid #1a5c2e; padding-bottom: 15px; }
        .header h1 { font-size: 18px; color: #1a5c2e; margin-bottom: 4px; }
        .header p  { font-size: 11px; color: #6b7280; }

        .stats { display: flex; gap: 12px; margin-bottom: 20px; }
        .stat  { flex: 1; background: #f0fdf4; border: 1px solid #a7f3d0; border-radius: 8px; padding: 10px; text-align: center; }
        .stat .num { font-size: 22px; font-weight: 700; color: #1a5c2e; }
        .stat .lbl { font-size: 10px; color: #6b7280; text-transform: uppercase; letter-spacing: 1px; }

        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th { background: #1a5c2e; color: #fff; padding: 8px 10px; font-size: 11px; text-align: left; }
        td { padding: 7px 10px; border-bottom: 1px solid #f0f1f3; font-size: 11px; }
        tr:nth-child(even) td { background: #f8f9fa; }
        tr:hover td { background: #e8f5ed; }

        .badge { padding: 2px 6px; border-radius: 10px; font-size: 9px; font-weight: 700; text-transform: uppercase; }
        .badge-point   { background: #e8f0fe; color: #3b5bdb; }
        .badge-line    { background: #fff3cd; color: #c8830a; }
        .badge-polygon { background: #e8f5ed; color: #1a5c2e; }

        .stars { color: #f59e0b; }
        .footer { text-align: center; font-size: 10px; color: #9ca3af; border-top: 1px solid #dee1e6; padding-top: 10px; }

        .print-btn {
            position: fixed; top: 20px; right: 20px;
            padding: 10px 20px; background: #1a5c2e; color: #fff;
            border: none; border-radius: 8px; cursor: pointer;
            font-size: 13px; font-weight: 600; z-index: 999;
        }
        .back-btn {
            position: fixed; top: 20px; right: 130px;
            padding: 10px 20px; background: #f0f1f3; color: #374151;
            border: none; border-radius: 8px; cursor: pointer;
            font-size: 13px; font-weight: 600; z-index: 999;
        }
        @media print {
            .print-btn, .back-btn { display: none; }
            body { padding: 0; }
        }
    </style>
</head>
<body>

<button class="back-btn" onclick="history.back()">← Kembali</button>
<button class="print-btn" onclick="window.print()">🖨️ Cetak / Simpan PDF</button>

{{-- HEADER --}}
<div class="header">
    <h1>🗺️ GeoTour Pati: Temukan Pesona di Setiap Sudut Pati</h1>
    <p>Dicetak pada {{ now()->format('d F Y, H:i') }} WIB &nbsp;|&nbsp; WebGIS Pariwisata Kabupaten Pati</p>
</div>

{{-- STATISTIK --}}
<div class="stats">
    <div class="stat"><div class="num">{{ $stats['total'] }}</div><div class="lbl">Total Feature</div></div>
    <div class="stat"><div class="num">{{ $stats['points'] }}</div><div class="lbl">Titik Wisata</div></div>
    <div class="stat"><div class="num">{{ $stats['lines'] }}</div><div class="lbl">Jalur Wisata</div></div>
    <div class="stat"><div class="num">{{ $stats['polygons'] }}</div><div class="lbl">Kawasan Wisata</div></div>
</div>

{{-- TABEL --}}
<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Nama Wisata</th>
            <th>Jenis</th>
            <th>Deskripsi</th>
            <th>Koordinat</th>
            <th>Rating</th>
            <th>Ulasan</th>
            <th>Dibuat Oleh</th>
            <th>Tanggal</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($features as $i => $f)
            @php
                $avgRating = $f->reviews->count()
                    ? round($f->reviews->avg('rating'), 1) : null;
                $typeLabel = ['point'=>'Titik','line'=>'Garis','polygon'=>'Poligon'][$f->type];
                $typeBadge = ['point'=>'badge-point','line'=>'badge-line','polygon'=>'badge-polygon'][$f->type];
                $coords = $f->type === 'point'
                    ? number_format($f->latitude,4).', '.number_format($f->longitude,4)
                    : count($f->coordinates ?? []).' titik';
            @endphp
            <tr>
                <td>{{ $i + 1 }}</td>
                <td><strong>{{ $f->name }}</strong></td>
                <td><span class="badge {{ $typeBadge }}">{{ $typeLabel }}</span></td>
                <td>{{ Str::limit($f->description ?? '-', 50) }}</td>
                <td style="font-family:monospace;font-size:10px">{{ $coords }}</td>
                <td>
                    @if ($avgRating)
                        <span class="stars">{{ str_repeat('★', (int)round($avgRating)) }}{{ str_repeat('☆', 5-(int)round($avgRating)) }}</span>
                        {{ $avgRating }}
                    @else
                        <span style="color:#9ca3af">—</span>
                    @endif
                </td>
                <td style="text-align:center">{{ $f->reviews->count() }}</td>
                <td>{{ $f->user->name ?? '—' }}</td>
                <td>{{ $f->created_at->format('d/m/Y') }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

<div class="footer">
    WebGIS Pariwisata Kabupaten Pati &nbsp;·&nbsp; Total {{ $features->count() }} data wisata
</div>

</body>
</html>
