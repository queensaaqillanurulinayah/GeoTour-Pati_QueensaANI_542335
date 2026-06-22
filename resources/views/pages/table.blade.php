@extends('layouts.app')

@section('title', 'Daftar Wisata — GeoTour Pati: Temukan Pesona di Setiap Sudut Pati')

@section('content')
<div style="flex:1;padding:1.5rem;overflow-y:auto;background:var(--gray-50)">

    {{-- HEADER --}}
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.5rem;flex-wrap:wrap;gap:1rem">
    <div>
        <h2 style="font-size:1.3rem;font-weight:700;color:var(--gray-800)">
            <i class="ti ti-table" style="color:var(--green-mid)"></i> Daftar Wisata
        </h2>
        <p style="font-size:13px;color:var(--gray-400);margin-top:4px">
            Semua feature wisata yang tersimpan di database
        </p>
    </div>

    <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap">

        {{-- Tombol Export --}}
        <a href="{{ route('export.csv') }}"
           class="btn btn-success"
           style="text-decoration:none;padding:8px 14px;font-size:13px">
            <i class="ti ti-file-spreadsheet"></i> Export CSV
        </a>
        <a href="{{ route('export.pdf') }}"
           class="btn btn-warning"
           style="text-decoration:none;padding:8px 14px;font-size:13px">
            <i class="ti ti-file-type-pdf"></i> Export PDF
        </a>

        {{-- Filter Tabs --}}
        <div class="table-tabs">
            <a href="{{ route('table.index') }}"
               class="table-tab {{ $type === 'all' ? 'active' : '' }}">Semua</a>
            <a href="{{ route('table.index', ['type' => 'point']) }}"
               class="table-tab {{ $type === 'point' ? 'active' : '' }}">Titik</a>
            <a href="{{ route('table.index', ['type' => 'line']) }}"
               class="table-tab {{ $type === 'line' ? 'active' : '' }}">Garis</a>
            <a href="{{ route('table.index', ['type' => 'polygon']) }}"
               class="table-tab {{ $type === 'polygon' ? 'active' : '' }}">Poligon</a>
        </div>
    </div>
</div>

    {{-- TABEL --}}
    @if ($features->isEmpty())
        <div style="text-align:center;padding:4rem;color:var(--gray-400)">
            <i class="ti ti-database-off" style="font-size:48px;display:block;margin-bottom:1rem"></i>
            Belum ada data wisata untuk kategori ini.
        </div>
    @else
        <div style="overflow-x:auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Foto</th>
                        <th>Nama Wisata</th>
                        <th>Jenis</th>
                        <th>Deskripsi</th>
                        <th>Koordinat</th>
                        <th>Rating</th>
                        <th>Ulasan</th>
                        <th>Dibuat Oleh</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($features as $i => $feature)
                        @php
                            $avgRating = $feature->reviews->count()
                                ? round($feature->reviews->avg('rating'), 1)
                                : null;

                            $typeLabel = ['point' => 'Titik Wisata', 'line' => 'Jalur Wisata', 'polygon' => 'Kawasan Wisata'][$feature->type];
                            $typeBadge = ['point' => 'badge-point', 'line' => 'badge-line', 'polygon' => 'badge-polygon'][$feature->type];

                            if ($feature->type === 'point') {
                                $coordText = number_format($feature->latitude, 5) . ', ' . number_format($feature->longitude, 5);
                            } else {
                                $coordText = count($feature->coordinates ?? []) . ' titik koordinat';
                            }
                        @endphp
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>
                                @if ($feature->photo)
                                    <img src="{{ asset('storage/' . $feature->photo) }}"
                                         style="width:40px;height:40px;border-radius:6px;object-fit:cover" alt="">
                                @else
                                    <div style="width:40px;height:40px;border-radius:6px;background:var(--gray-100);display:flex;align-items:center;justify-content:center">
                                        <i class="ti ti-photo" style="font-size:16px;color:var(--gray-400)"></i>
                                    </div>
                                @endif
                            </td>
                            <td><strong>{{ $feature->name }}</strong></td>
                            <td><span class="feature-type-badge {{ $typeBadge }}">{{ $typeLabel }}</span></td>
                            <td style="max-width:200px;font-size:12px">
                                {{ Str::limit($feature->description ?? '—', 60) }}
                            </td>
                            <td style="font-size:11px;font-family:monospace">{{ $coordText }}</td>
                            <td>
                                @if ($avgRating)
                                    <span style="color:#f59e0b">
                                        @for ($s = 1; $s <= 5; $s++)
                                            {{ $s <= round($avgRating) ? '★' : '☆' }}
                                        @endfor
                                    </span>
                                    <span style="font-size:12px;color:var(--gray-600)"> {{ $avgRating }}/5</span>
                                @else
                                    <span style="color:var(--gray-400);font-size:12px">—</span>
                                @endif
                            </td>
                            <td style="text-align:center">{{ $feature->reviews->count() }}</td>
                            <td style="font-size:12px">{{ $feature->user->name ?? '—' }}</td>
                            <td style="font-size:12px">{{ $feature->created_at->format('d M Y') }}</td>
                            <td>
                                <div style="display:flex;gap:6px">
                                    <a href="{{ route('map.index') }}#feature-{{ $feature->id }}"
                                       class="btn btn-warning" style="padding:5px 10px;font-size:11px;text-decoration:none"
                                       title="Lihat di peta">
                                        <i class="ti ti-map-pin"></i>
                                    </a>
                                    @can('update', $feature)
                                        <button class="btn btn-secondary" style="padding:5px 10px;font-size:11px"
                                                onclick="editFromTable({{ $feature->id }})" title="Edit">
                                            <i class="ti ti-edit"></i>
                                        </button>
                                        <form method="POST" action="{{ route('features.destroy', $feature->id) }}"
                                              onsubmit="return confirm('Hapus feature ini?')" style="margin:0">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-danger"
                                                    style="padding:5px 10px;font-size:11px" title="Hapus">
                                                <i class="ti ti-trash"></i>
                                            </button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div style="margin-top:1rem;font-size:13px;color:var(--gray-400)">
            Menampilkan <strong style="color:var(--gray-700)">{{ $features->count() }}</strong> feature wisata
        </div>
    @endif
</div>

{{-- Simple inline edit via redirect ke peta --}}
<script>
function editFromTable(id) {
    window.location.href = '{{ route('map.index') }}' + '#edit-' + id;
}
</script>
@endsection
