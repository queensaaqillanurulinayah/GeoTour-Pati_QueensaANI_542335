<?php

namespace App\Http\Controllers;

use App\Models\Feature;
use App\Models\Review;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        // Ambil semua feature beserta reviews dan user
        $features = Feature::with(['reviews', 'user'])->get();

        // Hitung rata-rata rating tiap feature, urutkan tertinggi
        $topRated = $features
            ->filter(fn($f) => $f->reviews->count() > 0)
            ->map(function ($f) {
                return [
                    'id'           => $f->id,
                    'name'         => $f->name,
                    'description'  => $f->description,
                    'type'         => $f->type,
                    'photo'        => $f->photo ? asset('storage/' . $f->photo) : null,
                    'avg_rating'   => round($f->reviews->avg('rating'), 1),
                    'review_count' => $f->reviews->count(),
                    'created_by'   => $f->user->name ?? '—',
                    'latitude'     => $f->latitude,
                    'longitude'    => $f->longitude,
                ];
            })
            ->sortByDesc('avg_rating')
            ->values()
            ->take(10); // Top 10

        // Statistik umum
        $stats = [
            'total_features' => Feature::count(),
            'total_points'   => Feature::where('type', 'point')->count(),
            'total_lines'    => Feature::where('type', 'line')->count(),
            'total_polygons' => Feature::where('type', 'polygon')->count(),
            'total_reviews'  => Review::count(),
            'total_users'    => User::count(),
        ];

        return view('pages.dashboard', compact('topRated', 'stats'));
    }
}
