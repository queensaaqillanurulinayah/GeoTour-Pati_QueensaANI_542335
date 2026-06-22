<?php

namespace App\Http\Controllers;

use App\Models\Feature;

class ExportController extends Controller
{
    // ─── Export CSV ───────────────────────────────────────────────────────────
    public function csv()
    {
        $features = Feature::with(['user', 'reviews'])->get();

        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename="wisata-pati-' . date('Y-m-d') . '.csv"',
        ];

        $callback = function () use ($features) {
            $file = fopen('php://output', 'w');

            // Header kolom
            fputcsv($file, [
                'No', 'Nama Wisata', 'Jenis', 'Deskripsi',
                'Latitude', 'Longitude', 'Rating', 'Jumlah Ulasan',
                'Dibuat Oleh', 'Tanggal Dibuat',
            ]);

            foreach ($features as $i => $f) {
                $avgRating = $f->reviews->count()
                    ? round($f->reviews->avg('rating'), 1)
                    : '-';

                $typeLabel = [
                    'point'   => 'Titik Wisata',
                    'line'    => 'Jalur Wisata',
                    'polygon' => 'Kawasan Wisata',
                ][$f->type];

                fputcsv($file, [
                    $i + 1,
                    $f->name,
                    $typeLabel,
                    $f->description ?? '-',
                    $f->latitude ?? '-',
                    $f->longitude ?? '-',
                    $avgRating,
                    $f->reviews->count(),
                    $f->user->name ?? '-',
                    $f->created_at->format('d/m/Y'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    // ─── Export PDF (pakai HTML print) ───────────────────────────────────────
    public function pdf()
    {
        $features = Feature::with(['user', 'reviews'])->get();

        $stats = [
            'total'    => $features->count(),
            'points'   => $features->where('type', 'point')->count(),
            'lines'    => $features->where('type', 'line')->count(),
            'polygons' => $features->where('type', 'polygon')->count(),
        ];

        return view('pages.export-pdf', compact('features', 'stats'));
    }
}
