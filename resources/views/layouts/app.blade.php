<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'GeoTour Pati: Temukan Pesona di Setiap Sudut Pati')</title>

    {{-- Leaflet CSS --}}
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet-draw@1.0.4/dist/leaflet.draw.css" />

    {{-- Tabler Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.31.0/dist/tabler-icons.min.css" />

    {{-- App CSS --}}
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    @stack('styles')
</head>

<body>

    {{-- TOP NAV --}}
    <nav class="topnav">
        <a href="{{ route('map.index') }}" class="nav-brand">
            <div class="nav-brand-icon">
                <i class="ti ti-map-pin" style="color:#7ee8a0;font-size:18px"></i>
            </div>
            <div>
                <div class="nav-brand-text">GeoTour Pati</div>
                <div class="nav-brand-sub">Temukan Pesona di Setiap Sudut Pati</div>
            </div>
        </a>

        <div class="nav-spacer"></div>

        <div class="nav-tabs">
            <a href="{{ route('dashboard.index') }}"
                class="nav-tab {{ request()->routeIs('dashboard.index') ? 'active' : '' }}">
                <i class="ti ti-chart-bar"></i> Dashboard
            </a>
            <a href="{{ route('map.index') }}" class="nav-tab {{ request()->routeIs('map.index') ? 'active' : '' }}">
                <i class="ti ti-map"></i> Peta Utama
            </a>
            <a href="{{ route('table.index') }}"
                class="nav-tab {{ request()->routeIs('table.index') ? 'active' : '' }}">
                <i class="ti ti-table"></i> Daftar Wisata
            </a>
        </div>

        <div class="nav-spacer"></div>

        <div class="nav-user">
            <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
            <span>{{ auth()->user()->name }}</span>
        </div>

        <form method="POST" action="{{ route('logout') }}" style="margin:0">
            @csrf
            <button type="submit" class="btn-logout">
                <i class="ti ti-logout"></i> Keluar
            </button>
        </form>
    </nav>

    {{-- MAIN CONTENT --}}
    <div id="mainContent">
        @yield('content')
    </div>

    {{-- Leaflet JS --}}
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet-draw@1.0.4/dist/leaflet.draw.js"></script>

    {{-- App JS globals --}}
    <script>
        window.APP = {
            csrfToken: '{{ csrf_token() }}',
            userId: {{ auth()->id() }},
            userName: '{{ auth()->user()->name }}',
            userRole: '{{ auth()->user()->role }}',
            routes: {
                features: '{{ route('features.store') }}',
                featuresApi: '{{ route('features.api') }}',
                featureUpdate: '{{ url('features') }}',
                featureDelete: '{{ url('features') }}',
                reviewStore: '{{ url('features') }}',
                reviewDelete: '{{ url('reviews') }}',
            },
            storageUrl: '{{ asset('storage') }}',
        };
    </script>

    @stack('scripts')
</body>

</html>
