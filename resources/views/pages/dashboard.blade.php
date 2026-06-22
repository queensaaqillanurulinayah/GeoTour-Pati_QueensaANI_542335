@extends('layouts.app')

@section('title', 'Dashboard — GeoTour Pati: Temukan Pesona di Setiap Sudut Pati')

@push('styles')
<style>
    #mainContent {
        overflow-y: auto;
        padding: 1.75rem;
        background: var(--gray-50);
    }

    .page-header { margin-bottom: 1.75rem; }
    .page-header h2 {
        font-size: 1.4rem; font-weight: 700; color: var(--gray-800);
        display: flex; align-items: center; gap: 10px;
    }
    .page-header p { font-size: 13px; color: var(--gray-400); margin-top: 4px; }

    /* Stats Cards */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(6, 1fr);
        gap: 1rem;
        margin-bottom: 2rem;
    }
    .stat-card {
        background: #fff;
        border-radius: 12px;
        padding: 1.25rem;
        box-shadow: var(--shadow);
        border-left: 4px solid var(--green-mid);
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .stat-card.blue   { border-left-color: #3b5bdb; }
    .stat-card.amber  { border-left-color: #c8830a; }
    .stat-card.green  { border-left-color: #1a5c2e; }
    .stat-card.purple { border-left-color: #7c3aed; }
    .stat-card.rose   { border-left-color: #e11d48; }
    .stat-card .sc-label {
        font-size: 11px; font-weight: 600; text-transform: uppercase;
        letter-spacing: 1px; color: var(--gray-400);
    }
    .stat-card .sc-num {
        font-size: 2rem; font-weight: 700; color: var(--gray-800); line-height: 1;
    }
    .stat-card .sc-icon {
        font-size: 28px; color: var(--gray-200);
        align-self: flex-end; margin-top: -2rem;
    }

    /* Top Rated Section */
    .section-title {
        font-size: 15px; font-weight: 700; color: var(--gray-800);
        margin-bottom: 1rem; display: flex; align-items: center; gap: 8px;
    }

    .top-rated-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 1.25rem;
    }

    .wisata-card {
        background: #fff;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: var(--shadow);
        border: 1px solid var(--gray-200);
        transition: transform .2s, box-shadow .2s;
        position: relative;
    }
    .wisata-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 30px rgba(0,0,0,0.12);
    }

    /* Rank badge */
    .rank-badge {
        position: absolute;
        top: 10px; left: 10px;
        width: 32px; height: 32px;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 13px; font-weight: 700; color: #fff;
        z-index: 2;
    }
    .rank-1 { background: #f59e0b; box-shadow: 0 2px 8px rgba(245,158,11,.4); }
    .rank-2 { background: #9ca3af; box-shadow: 0 2px 8px rgba(156,163,175,.4); }
    .rank-3 { background: #c8830a; box-shadow: 0 2px 8px rgba(200,131,10,.4); }
    .rank-other { background: var(--green-dark); }

    .wisata-img {
        width: 100%; height: 160px; object-fit: cover; display: block;
    }
    .wisata-img-ph {
        width: 100%; height: 160px;
        background: linear-gradient(135deg, var(--green-pale), var(--gray-100));
        display: flex; flex-direction: column; align-items: center; justify-content: center;
        color: var(--gray-400); font-size: 12px; gap: 8px;
    }
    .wisata-img-ph i { font-size: 36px; color: var(--gray-300); }

    .wisata-body { padding: 1rem 1.25rem; }

    .wisata-type {
        font-size: 10px; font-weight: 700; text-transform: uppercase;
        letter-spacing: .5px; padding: 2px 8px; border-radius: 12px;
        display: inline-block; margin-bottom: 6px;
    }

    .wisata-name {
        font-size: 15px; font-weight: 700; color: var(--gray-800);
        margin-bottom: 4px; line-height: 1.3;
    }

    .wisata-desc {
        font-size: 12px; color: var(--gray-400); margin-bottom: 10px;
        line-height: 1.5;
        display: -webkit-box; -webkit-line-clamp: 2;
        -webkit-box-orient: vertical; overflow: hidden;
    }

    .wisata-rating {
        display: flex; align-items: center; gap: 8px; margin-bottom: 10px;
    }
    .stars-display { color: #f59e0b; font-size: 14px; letter-spacing: 1px; }
    .rating-num {
        font-size: 18px; font-weight: 700; color: var(--gray-800);
    }
    .rating-count {
        font-size: 11px; color: var(--gray-400);
    }

    .wisata-footer {
        border-top: 1px solid var(--gray-100);
        padding: 10px 1.25rem;
        display: flex; align-items: center; justify-content: space-between;
        font-size: 12px; color: var(--gray-400);
    }

    /* Empty state */
    .empty-state {
        text-align: center; padding: 4rem;
        color: var(--gray-400); background: #fff;
        border-radius: 14px; box-shadow: var(--shadow);
    }
    .empty-state i { font-size: 56px; display: block; margin-bottom: 1rem; color: var(--gray-300); }
    .empty-state h3 { font-size: 16px; color: var(--gray-600); margin-bottom: 8px; }
    .empty-state p  { font-size: 13px; }

    @media (max-width: 900px) {
        .stats-grid { grid-template-columns: repeat(3, 1fr); }
    }
    @media (max-width: 600px) {
        .stats-grid { grid-template-columns: repeat(2, 1fr); }
    }
</style>
@endpush

@section('content')
<div>
    {{-- PAGE HEADER --}}
    <div class="page-header">
        <h2>
            <i class="ti ti-chart-bar" style="color:var(--green-mid)"></i>
            Dashboard Statistik
        </h2>
        <p>Ringkasan data dan wisata dengan rating tertinggi di Kabupaten Pati</p>
    </div>

    {{-- STATS CARDS --}}
    <div class="stats-grid">
        <div class="stat-card green">
            <div class="sc-label">Total Feature</div>
            <div class="sc-num">{{ $stats['total_features'] }}</div>
            <i class="ti ti-map sc-icon"></i>
        </div>
        <div class="stat-card blue">
            <div class="sc-label">Titik Wisata</div>
            <div class="sc-num">{{ $stats['total_points'] }}</div>
            <i class="ti ti-map-pin sc-icon"></i>
        </div>
        <div class="stat-card amber">
            <div class="sc-label">Jalur Wisata</div>
            <div class="sc-num">{{ $stats['total_lines'] }}</div>
            <i class="ti ti-line sc-icon"></i>
        </div>
        <div class="stat-card green">
            <div class="sc-label">Kawasan Wisata</div>
            <div class="sc-num">{{ $stats['total_polygons'] }}</div>
            <i class="ti ti-pentagon sc-icon"></i>
        </div>
        <div class="stat-card purple">
            <div class="sc-label">Total Ulasan</div>
            <div class="sc-num">{{ $stats['total_reviews'] }}</div>
            <i class="ti ti-message-circle sc-icon"></i>
        </div>
        <div class="stat-card rose">
            <div class="sc-label">Total Pengguna</div>
            <div class="sc-num">{{ $stats['total_users'] }}</div>
            <i class="ti ti-users sc-icon"></i>
        </div>
    </div>

    {{-- TOP RATED --}}
    <div class="section-title">
        <i class="ti ti-trophy" style="color:#f59e0b;font-size:20px"></i>
        Wisata dengan Rating Tertinggi
        <span style="font-size:12px;font-weight:400;color:var(--gray-400);margin-left:4px">
            (berdasarkan rata-rata ulasan pengunjung)
        </span>
    </div>

    @if ($topRated->isEmpty())
        <div class="empty-state">
            <i class="ti ti-star-off"></i>
            <h3>Belum Ada Ulasan</h3>
            <p>Tambahkan ulasan pada wisata untuk melihat peringkat di sini.</p>
        </div>
    @else
        <div class="top-rated-grid">
            @foreach ($topRated as $i => $wisata)
                @php
                    $rank = $i + 1;
                    $rankClass = $rank === 1 ? 'rank-1' : ($rank === 2 ? 'rank-2' : ($rank === 3 ? 'rank-3' : 'rank-other'));
                    $typeLabel = ['point' => 'Titik Wisata', 'line' => 'Jalur Wisata', 'polygon' => 'Kawasan Wisata'][$wisata['type']];
                    $typeBadge = ['point' => 'badge-point', 'line' => 'badge-line', 'polygon' => 'badge-polygon'][$wisata['type']];
                    $fullStars = (int) round($wisata['avg_rating']);
                    $emptyStars = 5 - $fullStars;
                @endphp

                <div class="wisata-card">
                    {{-- Rank Badge --}}
                    <div class="rank-badge {{ $rankClass }}">
                        {{ $rank <= 3 ? ['🥇','🥈','🥉'][$rank-1] : '#'.$rank }}
                    </div>

                    {{-- Foto --}}
                    @if ($wisata['photo'])
                        <img src="{{ $wisata['photo'] }}" class="wisata-img" alt="{{ $wisata['name'] }}">
                    @else
                        <div class="wisata-img-ph">
                            <i class="ti ti-photo"></i>
                            <span>Tidak ada foto</span>
                        </div>
                    @endif

                    {{-- Body --}}
                    <div class="wisata-body">
                        <span class="wisata-type {{ $typeBadge }}">{{ $typeLabel }}</span>
                        <div class="wisata-name">{{ $wisata['name'] }}</div>
                        <div class="wisata-desc">{{ $wisata['description'] ?? 'Tidak ada deskripsi.' }}</div>

                        {{-- Rating --}}
                        <div class="wisata-rating">
                            <div class="rating-num">{{ $wisata['avg_rating'] }}</div>
                            <div>
                                <div class="stars-display">
                                    @for ($s = 0; $s < $fullStars; $s++) ★ @endfor
                                    @for ($s = 0; $s < $emptyStars; $s++) ☆ @endfor
                                </div>
                                <div class="rating-count">{{ $wisata['review_count'] }} ulasan</div>
                            </div>
                        </div>
                    </div>

                    {{-- Footer --}}
                    <div class="wisata-footer">
                        <span><i class="ti ti-user" style="font-size:12px"></i> {{ $wisata['created_by'] }}</span>
                        @if ($wisata['latitude'])
                            <a href="{{ route('map.index') }}#feature-{{ $wisata['id'] }}"
                               style="color:var(--green-mid);text-decoration:none;font-weight:500;display:flex;align-items:center;gap:4px">
                                <i class="ti ti-map-pin" style="font-size:12px"></i> Lihat di Peta
                            </a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
