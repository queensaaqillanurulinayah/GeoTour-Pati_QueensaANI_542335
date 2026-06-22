@extends('layouts.app')

@section('title', 'Peta Wisata — GeoTour Pati: Temukan Pesona di Setiap Sudut Pati')

@push('styles')
    <style>
        #mainContent {
            display: flex;
            height: calc(100vh - 58px);
            overflow: hidden;
        }

        #map {
            width: 100%;
            height: 100%;
        }

        /* Leaflet popup */
        .leaflet-popup-content-wrapper {
            border-radius: 12px !important;
            box-shadow: 0 8px 30px rgba(0, 0, 0, .15) !important;
            min-width: 240px;
            padding: 0 !important;
            overflow: hidden;
        }

        .leaflet-popup-content {
            margin: 0 !important;
            width: 260px !important;
        }

        .popup-inner {
            padding: 14px;
        }

        .popup-img {
            width: 100%;
            height: 130px;
            object-fit: cover;
            display: block;
        }

        .popup-img-ph {
            width: 100%;
            height: 80px;
            background: #f3f4f6;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #9ca3af;
            font-size: 12px;
            gap: 6px;
        }

        .popup-type {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            margin-bottom: 6px;
        }

        .popup-name {
            font-size: 15px;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 4px;
        }

        .popup-stars {
            font-size: 12px;
            color: #f59e0b;
            margin-bottom: 4px;
        }

        .popup-desc {
            font-size: 12px;
            color: #6b7280;
            margin-bottom: 8px;
            line-height: 1.5;
        }

        .popup-coords {
            font-size: 10px;
            color: #9ca3af;
            margin-bottom: 10px;
            font-family: monospace;
        }

        .popup-actions {
            display: flex;
            gap: 6px;
        }

        .popup-btn {
            flex: 1;
            padding: 7px 4px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            font-size: 11px;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 3px;
            transition: all .2s;
        }

        .pb-del {
            background: #fee2e2;
            color: #dc2626;
        }

        .pb-del:hover {
            background: #fecaca;
        }

        .pb-edit {
            background: #dbeafe;
            color: #1e40af;
        }

        .pb-edit:hover {
            background: #bfdbfe;
        }

        .pb-det {
            background: #e8f5ed;
            color: #1a5c2e;
        }

        .pb-det:hover {
            background: #c6e9d4;
        }
    </style>
@endpush

@section('content')
    <div class="sidebar">
        {{-- HEADER --}}
        <div class="sidebar-header">
            <div class="sidebar-title"><i class="ti ti-tool" style="color:var(--green-mid)"></i> Alat Peta</div>
        </div>

        {{-- SEARCH --}}
        <div class="tool-section">
            <div class="tool-section-label">Cari Wisata</div>
            <div style="position:relative">
                <i class="ti ti-search"
                    style="position:absolute;left:10px;top:50%;transform:translateY(-50%);color:var(--gray-400);font-size:16px"></i>
                <input class="form-input" id="searchInput" placeholder="Ketik nama wisata..."
                    style="padding-left:34px;font-size:13px" oninput="searchFeature(this.value)">
            </div>
            <div id="searchResults" style="margin-top:8px"></div>
        </div>

        {{-- DRAW TOOLS --}}
        <div class="tool-section">
            <div class="tool-section-label">Tambah Feature</div>
            <div class="draw-tools">
                <button class="draw-btn" id="btnPoint" onclick="activateDraw('point')">
                    <i class="ti ti-map-pin"></i> Titik
                </button>
                <button class="draw-btn" id="btnLine" onclick="activateDraw('line')">
                    <i class="ti ti-line"></i> Garis
                </button>
                <button class="draw-btn" id="btnPolygon" onclick="activateDraw('polygon')">
                    <i class="ti ti-pentagon"></i> Poligon
                </button>
            </div>
        </div>

        {{-- BASEMAP --}}
        <div class="tool-section">
            <div class="tool-section-label">Peta Dasar</div>
            <div class="basemap-opts">
                <button class="basemap-btn active" onclick="setBasemap('osm',this)">OpenStreetMap</button>
                <button class="basemap-btn" onclick="setBasemap('satellite',this)">Satelit</button>
                <button class="basemap-btn" onclick="setBasemap('topo',this)">Topografi</button>
                <button class="basemap-btn" onclick="setBasemap('dark',this)">Gelap</button>
            </div>
        </div>

        {{-- FILTER --}}
        <div class="tool-section">
            <div class="tool-section-label">Filter Feature</div>
            <div class="draw-tools">
                <button class="draw-btn active" id="filterAll" onclick="filterLayer('all',this)"
                    style="grid-column:1/-1;flex-direction:row;gap:6px">
                    <i class="ti ti-filter"></i> Semua
                </button>
                <button class="draw-btn" onclick="filterLayer('point',this)"><i class="ti ti-map-pin"></i> Titik</button>
                <button class="draw-btn" onclick="filterLayer('line',this)"><i class="ti ti-line"></i> Garis</button>
                <button class="draw-btn" onclick="filterLayer('polygon',this)"><i class="ti ti-pentagon"></i>
                    Poligon</button>
            </div>
        </div>

        {{-- FEATURE LIST --}}
        <div style="padding:.75rem 1rem;border-bottom:1px solid var(--gray-100);flex-shrink:0">
            <div class="tool-section-label" style="margin-bottom:8px">Feature Tersimpan</div>
        </div>
        <div id="featureList" style="flex:1;overflow-y:auto;padding:.75rem"></div>
    </div>

    {{-- MAP --}}
    <div class="map-area">
        <div id="map"></div>

        {{-- Counter overlay --}}
        <div class="map-overlay-info">
            <div style="font-size:11px;color:var(--gray-400);margin-bottom:6px;font-weight:600">TOTAL FEATURE</div>
            <div class="feature-counts">
                <div class="count-item">
                    <div class="count-dot" style="background:#3b5bdb"></div><span
                        id="cntPoint">{{ $stats['points'] }}</span> Titik
                </div>
                <div class="count-item">
                    <div class="count-dot" style="background:#c8830a"></div><span
                        id="cntLine">{{ $stats['lines'] }}</span> Garis
                </div>
                <div class="count-item">
                    <div class="count-dot" style="background:#1a5c2e"></div><span
                        id="cntPolygon">{{ $stats['polygons'] }}</span> Poligon
                </div>
            </div>
        </div>

        {{-- Draw status --}}
        <div class="draw-status" id="drawStatus" style="display:none">
            <i class="ti ti-info-circle"></i>
            <span id="drawStatusText"></span> — Tekan <b>ESC</b> untuk batal
        </div>
    </div>

    {{-- ========== MODAL: TAMBAH FEATURE ========== --}}
    <div class="modal-overlay" id="modalAdd" style="display:none">
        <div class="modal">
            <div class="modal-header">
                <div class="modal-title">
                    <i class="ti ti-map-pin" style="color:var(--green-mid)"></i>
                    <span id="modalAddTitle">Tambah Feature</span>
                </div>
                <button class="btn-close" onclick="closeModal('modalAdd')"><i class="ti ti-x"></i></button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Nama Wisata *</label>
                    <input class="form-input" id="fName" placeholder="cth: Pantai Karobelah">
                </div>
                <div class="form-group">
                    <label class="form-label">Deskripsi</label>
                    <textarea class="form-input" id="fDesc" rows="3" placeholder="Deskripsi tempat wisata..."></textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Koordinat</label>
                    <div class="coords-box" id="fCoords">—</div>
                </div>
                <div class="form-group">
                    <label class="form-label">Foto Wisata</label>
                    <input class="form-input" type="file" id="fPhoto" accept="image/*"
                        onchange="previewImg(this,'fPhotoPreview')">
                    <div id="fPhotoPreview" class="img-preview">
                        <span><i class="ti ti-photo" style="font-size:24px;display:block;margin-bottom:4px"></i>Belum ada
                            foto</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" onclick="closeModal('modalAdd')">Batal</button>
                <button class="btn btn-success" onclick="saveFeature()"><i class="ti ti-check"></i> Simpan</button>
            </div>
        </div>
    </div>

    {{-- ========== MODAL: EDIT FEATURE ========== --}}
    <div class="modal-overlay" id="modalEdit" style="display:none">
        <div class="modal">
            <div class="modal-header">
                <div class="modal-title"><i class="ti ti-edit" style="color:#3b5bdb"></i> Edit Feature</div>
                <button class="btn-close" onclick="closeModal('modalEdit')"><i class="ti ti-x"></i></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info" style="margin-bottom:1rem">
                    <i class="ti ti-info-circle"></i>
                    Ubah nama/deskripsi/foto di bawah, atau klik
                    <b>"Geser Lokasi"</b> untuk pindahkan posisi di peta.
                </div>

                {{-- Tambahkan tombol geser --}}
                <div style="margin-bottom:1rem">
                    <button class="btn btn-warning" style="width:100%" onclick="startMoveFeature()">
                        <i class="ti ti-map-pin-move"></i> Geser Lokasi / Ubah Bentuk di Peta
                    </button>
                </div>
                <input type="hidden" id="eId">
                <div class="form-group">
                    <label class="form-label">Nama Wisata *</label>
                    <input class="form-input" id="eName">
                </div>
                <div class="form-group">
                    <label class="form-label">Deskripsi</label>
                    <textarea class="form-input" id="eDesc" rows="3"></textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Ganti Foto (opsional)</label>
                    <input class="form-input" type="file" id="ePhoto" accept="image/*"
                        onchange="previewImg(this,'ePhotoPreview')">
                    <div id="ePhotoPreview" class="img-preview"><span>Foto saat ini</span></div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" onclick="closeModal('modalEdit')">Batal</button>
                <button class="btn btn-success" onclick="saveEdit()"><i class="ti ti-check"></i> Simpan
                    Perubahan</button>
            </div>
        </div>
    </div>

    {{-- ========== MODAL: DETAIL & ULASAN ========== --}}
    <div class="modal-overlay" id="modalDetail" style="display:none">
        <div class="modal" style="max-width:520px">
            <div class="modal-header">
                <div class="modal-title"><i class="ti ti-star" style="color:#f59e0b"></i> Detail & Ulasan</div>
                <button class="btn-close" onclick="closeModal('modalDetail')"><i class="ti ti-x"></i></button>
            </div>
            <div class="modal-body">
                <div id="detailContent"></div>
                <hr style="border:none;border-top:1px solid var(--gray-200);margin:1.25rem 0">
                <h4 style="font-size:14px;font-weight:600;margin-bottom:1rem;color:var(--gray-800)">
                    <i class="ti ti-message-circle"></i> Tambah Ulasan
                </h4>
                <input type="hidden" id="detailFeatureId">
                <div class="form-group">
                    <label class="form-label">Nama Pengulas</label>
                    <input class="form-input" id="reviewerName" placeholder="Masukkan nama Anda"
                        value="{{ auth()->user()->name }}">
                </div>

                <div class="form-group">
                    <label class="form-label">Rating</label>
                    <div class="star-rating" id="starRating">
                        @for ($i = 1; $i <= 5; $i++)
                            <button class="star-btn" data-star="{{ $i }}"
                                onclick="setRating({{ $i }})">★</button>
                        @endfor
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Komentar</label>
                    <textarea class="form-input" id="commentText" rows="3" placeholder="Tulis pengalaman Anda..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" onclick="closeModal('modalDetail')">Tutup</button>
                <button class="btn btn-success" onclick="saveReview()"><i class="ti ti-send"></i> Kirim Ulasan</button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Inject data dari server ke JS
        const FEATURES_DATA = @json($features);
    </script>
    <script src="{{ asset('js/map.js') }}"></script>
@endpush
