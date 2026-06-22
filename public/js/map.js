/**
 * WebGIS Pariwisata Kabupaten Pati
 * map.js — Logika peta utama dengan Leaflet & Leaflet.draw
 */

// ─── STATE ────────────────────────────────────────────────────────────────────
let map, drawnItems, baseLayers, currentBasemap = 'osm';
let features = [];
let pendingGeom = null;
let pendingType = null;
let activeDrawHandler = null;
let editingId = null;
let detailId = null;
let currentRating = 0;

// ─── INIT SAAT DOM SIAP ───────────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', function () {
    initMap();
    loadFeatures();
    handleHashAction();
});

// ─── INISIALISASI PETA ────────────────────────────────────────────────────────
function initMap() {
    map = L.map('map', {
        center: [-6.75, 111.03],
        zoom: 12,
        zoomControl: true,
    });

    baseLayers = {
        osm: L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors', maxZoom: 19,
        }),
        satellite: L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
            attribution: '© ESRI', maxZoom: 19,
        }),
        topo: L.tileLayer('https://{s}.tile.opentopomap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenTopoMap', maxZoom: 17,
        }),
        dark: L.tileLayer('https://tiles.stadiamaps.com/tiles/alidade_smooth_dark/{z}/{x}/{y}{r}.png', {
            attribution: '© Stadia Maps', maxZoom: 19,
        }),
    };

    baseLayers.osm.addTo(map);
    drawnItems = new L.FeatureGroup();
    map.addLayer(drawnItems);

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') cancelDraw();
    });

    map.on('draw:created', function (e) {
        onDrawCreated(e.layer);
    });
}

// ─── LOAD FEATURE DARI SERVER ─────────────────────────────────────────────────
function loadFeatures() {
    fetch(APP.routes.featuresApi, {
        headers: { 'X-CSRF-TOKEN': APP.csrfToken, 'Accept': 'application/json' },
    })
    .then(r => r.json())
    .then(data => {
        features = data;
        renderAllFeatures();
        updateCounts();
        renderFeatureList();
    })
    .catch(err => console.error('Gagal load features:', err));
}

// ─── RENDER FEATURE ───────────────────────────────────────────────────────────
function renderAllFeatures() {
    drawnItems.clearLayers();
    features.forEach(f => renderFeature(f));
}

function renderFeature(f) {
    let layer;
    const color = getColor(f.type);

    if (f.type === 'point') {
        const icon = L.divIcon({
            className: '',
            html: `<div style="background:${color};width:16px;height:16px;border-radius:50%;border:3px solid #fff;box-shadow:0 2px 8px rgba(0,0,0,0.35)"></div>`,
            iconAnchor: [8, 8],
        });
        layer = L.marker([f.latitude, f.longitude], { icon });
    } else if (f.type === 'line') {
        layer = L.polyline(f.coordinates, { color, weight: 4, opacity: 0.85 });
    } else {
        layer = L.polygon(f.coordinates, { color, fillColor: color, fillOpacity: 0.2, weight: 2 });
    }

    layer.featureId = f.id;
    layer.on('click', () => showPopup(f, layer));
    drawnItems.addLayer(layer);
    f._layer = layer;
}

// ─── POPUP ────────────────────────────────────────────────────────────────────
function showPopup(f, layer) {
    const color = getColor(f.type);
    const typeLabel = { point: 'Titik Wisata', line: 'Jalur Wisata', polygon: 'Kawasan Wisata' }[f.type];
    const stars = f.avg_rating ? '★'.repeat(Math.round(f.avg_rating)) + '☆'.repeat(5 - Math.round(f.avg_rating)) : '';
    const imgHtml = f.photo
        ? `<img src="${f.photo}" class="popup-img" alt="${f.name}">`
        : `<div class="popup-img-ph"><i class="ti ti-photo" style="font-size:22px"></i> Tidak ada foto</div>`;
    const coordsHtml = f.type === 'point'
        ? `<div class="popup-coords">📍 ${parseFloat(f.latitude).toFixed(5)}, ${parseFloat(f.longitude).toFixed(5)}</div>`
        : '';
    const ratingHtml = f.avg_rating
        ? `<div class="popup-stars">${stars} <span style="color:#6b7280;font-size:11px">${f.avg_rating}/5 (${f.review_count} ulasan)</span></div>`
        : `<div style="font-size:11px;color:#9ca3af;margin-bottom:4px">Belum ada ulasan</div>`;
    const canEdit = APP.userRole === 'admin' || f.created_by === APP.userName;
    const actionBtns = canEdit
        ? `<button class="popup-btn pb-del" onclick="deleteFeature(${f.id})"><i class="ti ti-trash"></i> Hapus</button>
           <button class="popup-btn pb-edit" onclick="openEdit(${f.id})"><i class="ti ti-edit"></i> Edit</button>`
        : '';
    const html = `
        ${imgHtml}
        <div class="popup-inner">
            <span class="popup-type" style="background:${color}22;color:${color}">${typeLabel}</span>
            <div class="popup-name">${f.name}</div>
            ${ratingHtml}
            <div class="popup-desc">${f.description || 'Tidak ada deskripsi.'}</div>
            ${coordsHtml}
            <div class="popup-actions">
                ${actionBtns}
                <button class="popup-btn pb-det" onclick="openDetail(${f.id})"><i class="ti ti-star"></i> Detail</button>
            </div>
        </div>`;
    let latlng = f.type === 'point' ? L.latLng(f.latitude, f.longitude) : layer.getBounds().getCenter();
    L.popup({ maxWidth: 270 }).setLatLng(latlng).setContent(html).openOn(map);
}

// ─── DRAW TOOLS ───────────────────────────────────────────────────────────────
function activateDraw(type) {
    cancelDraw();
    pendingType = type;
    const color = getColor(type);
    let handler, statusText;

    if (type === 'point') {
        handler = new L.Draw.Marker(map, {
            icon: L.divIcon({
                className: '',
                html: `<div style="background:${color};width:14px;height:14px;border-radius:50%;border:3px solid #fff;box-shadow:0 2px 6px rgba(0,0,0,0.4)"></div>`,
                iconAnchor: [7, 7],
            }),
        });
        statusText = 'Klik di peta untuk meletakkan titik wisata';
    } else if (type === 'line') {
        handler = new L.Draw.Polyline(map, { shapeOptions: { color, weight: 4 } });
        statusText = 'Klik untuk membuat jalur — klik ganda untuk selesai';
    } else {
        handler = new L.Draw.Polygon(map, { shapeOptions: { color, fillColor: color, fillOpacity: 0.2, weight: 2 } });
        statusText = 'Klik untuk membuat area — klik ganda untuk selesai';
    }

    document.getElementById('drawStatusText').textContent = statusText;
    document.getElementById('drawStatus').style.display = 'block';
    activeDrawHandler = handler;
    handler.enable();
    clearDrawBtns();
    const btnMap = { point: 'btnPoint', line: 'btnLine', polygon: 'btnPolygon' };
    document.getElementById(btnMap[type]).classList.add('active');
}

function onDrawCreated(layer) {
    let coords;
    if (pendingType === 'point') {
        const ll = layer.getLatLng();
        coords = { lat: ll.lat, lng: ll.lng };
    } else if (pendingType === 'line') {
        coords = layer.getLatLngs().map(ll => [ll.lat, ll.lng]);
    } else {
        coords = layer.getLatLngs()[0].map(ll => [ll.lat, ll.lng]);
    }
    pendingGeom = { type: pendingType, coords };
    clearDrawBtns();
    hideDraw();
    document.getElementById('fCoords').textContent = pendingType === 'point'
        ? `Lat: ${coords.lat.toFixed(6)}, Lng: ${coords.lng.toFixed(6)}`
        : `${coords.length} titik koordinat terpilih`;
    const titles = { point: 'Tambah Titik Wisata', line: 'Tambah Jalur Wisata', polygon: 'Tambah Kawasan Wisata' };
    document.getElementById('modalAddTitle').textContent = titles[pendingType];
    showModal('modalAdd');
}

function cancelDraw() {
    if (activeDrawHandler) { activeDrawHandler.disable(); activeDrawHandler = null; }
    hideDraw(); clearDrawBtns(); pendingType = null; pendingGeom = null;
}
function hideDraw() { document.getElementById('drawStatus').style.display = 'none'; }
function clearDrawBtns() { document.querySelectorAll('.draw-btn').forEach(b => b.classList.remove('active')); }

// ─── SIMPAN FEATURE BARU ──────────────────────────────────────────────────────
function saveFeature() {
    const name = document.getElementById('fName').value.trim();
    if (!name) { alert('Nama wisata wajib diisi!'); return; }
    if (!pendingGeom) { alert('Belum ada geometri yang digambar!'); return; }

    const formData = new FormData();
    formData.append('name', name);
    formData.append('description', document.getElementById('fDesc').value.trim());
    formData.append('type', pendingGeom.type);
    if (pendingGeom.type === 'point') {
        formData.append('latitude', pendingGeom.coords.lat);
        formData.append('longitude', pendingGeom.coords.lng);
    } else {
        formData.append('coordinates', JSON.stringify(pendingGeom.coords));
    }
    const photoFile = document.getElementById('fPhoto').files[0];
    if (photoFile) formData.append('photo', photoFile);
    formData.append('_token', APP.csrfToken);

    fetch(APP.routes.features, { method: 'POST', body: formData })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            features.push(data.feature);
            renderFeature(data.feature);
            updateCounts(); renderFeatureList();
            closeModal('modalAdd'); resetAddForm();
            pendingGeom = null; pendingType = null;
            showToast('Feature berhasil disimpan!', 'success');
        } else { alert('Gagal menyimpan: ' + (data.message || 'Error')); }
    })
    .catch(err => { console.error(err); alert('Terjadi kesalahan, coba lagi.'); });
}

function resetAddForm() {
    document.getElementById('fName').value = '';
    document.getElementById('fDesc').value = '';
    document.getElementById('fPhoto').value = '';
    document.getElementById('fCoords').textContent = '—';
    document.getElementById('fPhotoPreview').innerHTML =
        '<span><i class="ti ti-photo" style="font-size:24px;display:block;margin-bottom:4px"></i>Belum ada foto</span>';
}

// ─── EDIT FEATURE ─────────────────────────────────────────────────────────────
function openEdit(id) {
    editingId = id;
    const f = features.find(x => x.id === id);
    if (!f) return;
    document.getElementById('eId').value = id;
    document.getElementById('eName').value = f.name;
    document.getElementById('eDesc').value = f.description || '';
    const prev = document.getElementById('ePhotoPreview');
    prev.innerHTML = f.photo
        ? `<img src="${f.photo}" style="width:100%;height:150px;object-fit:cover;border-radius:8px">`
        : '<span><i class="ti ti-photo" style="font-size:24px;display:block;margin-bottom:4px"></i>Tidak ada foto</span>';
    map.closePopup();
    showModal('modalEdit');
}

function saveEdit() {
    const id = document.getElementById('eId').value;
    const name = document.getElementById('eName').value.trim();
    if (!name) { alert('Nama wisata wajib diisi!'); return; }

    const formData = new FormData();
    formData.append('name', name);
    formData.append('description', document.getElementById('eDesc').value.trim());
    formData.append('_method', 'PUT');
    formData.append('_token', APP.csrfToken);
    const photoFile = document.getElementById('ePhoto').files[0];
    if (photoFile) formData.append('photo', photoFile);

    fetch(`${APP.routes.featureUpdate}/${id}`, { method: 'POST', body: formData })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            const idx = features.findIndex(x => x.id == id);
            if (idx !== -1) {
                const oldLayer = features[idx]._layer;
                if (oldLayer) drawnItems.removeLayer(oldLayer);
                features[idx] = data.feature;
                renderFeature(data.feature);
            }
            updateCounts(); renderFeatureList();
            closeModal('modalEdit');
            showToast('Feature berhasil diperbarui!', 'success');
        } else { alert('Gagal update: ' + (data.message || 'Error')); }
    })
    .catch(err => { console.error(err); alert('Terjadi kesalahan, coba lagi.'); });
}

// ─── HAPUS FEATURE ────────────────────────────────────────────────────────────
function deleteFeature(id) {
    if (!confirm('Yakin ingin menghapus feature ini?')) return;
    fetch(`${APP.routes.featureDelete}/${id}`, {
        method: 'DELETE',
        headers: { 'X-CSRF-TOKEN': APP.csrfToken, 'Accept': 'application/json' },
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            const f = features.find(x => x.id === id);
            if (f && f._layer) drawnItems.removeLayer(f._layer);
            features = features.filter(x => x.id !== id);
            map.closePopup(); updateCounts(); renderFeatureList();
            showToast('Feature berhasil dihapus.', 'danger');
        } else { alert('Gagal hapus: ' + (data.message || 'Error')); }
    })
    .catch(err => { console.error(err); alert('Terjadi kesalahan, coba lagi.'); });
}

// ─── DETAIL & ULASAN ─────────────────────────────────────────────────────────
function openDetail(id) {
    detailId = id; currentRating = 0;
    const f = features.find(x => x.id === id);
    if (!f) return;
    document.getElementById('detailFeatureId').value = id;
    document.getElementById('commentText').value = '';
    document.querySelectorAll('.star-btn').forEach(b => b.classList.remove('active'));
    const typeLabel = { point: 'Titik Wisata', line: 'Jalur Wisata', polygon: 'Kawasan Wisata' }[f.type];
    const commentsHtml = f.reviews && f.reviews.length
        ? f.reviews.map(r => `
            <div class="comment-item">
                <div class="comment-stars">${'★'.repeat(r.rating)}${'☆'.repeat(5 - r.rating)}</div>
                <div class="comment-author">${r.user} <span style="color:#9ca3af;font-weight:400">· ${r.created_at}</span></div>
                <div class="comment-text">${r.comment}</div>
            </div>`).join('')
        : '<p style="color:var(--gray-400);font-size:13px">Belum ada ulasan. Jadilah yang pertama!</p>';
    document.getElementById('detailContent').innerHTML = `
        ${f.photo ? `<img src="${f.photo}" style="width:100%;height:180px;object-fit:cover;border-radius:10px;margin-bottom:1rem">` : ''}
        <div class="detail-grid">
            <div class="detail-card"><div class="detail-label">Nama</div><div class="detail-value">${f.name}</div></div>
            <div class="detail-card"><div class="detail-label">Jenis</div><div class="detail-value">${typeLabel}</div></div>
            <div class="detail-card"><div class="detail-label">Rating</div><div class="detail-value">${f.avg_rating ? '⭐ ' + f.avg_rating + '/5' : '—'}</div></div>
            <div class="detail-card"><div class="detail-label">Ulasan</div><div class="detail-value">${f.review_count} ulasan</div></div>
        </div>
        ${f.description ? `<p style="font-size:13px;color:var(--gray-600);line-height:1.6;margin-bottom:1rem">${f.description}</p>` : ''}
        <h4 style="font-size:13px;font-weight:600;margin-bottom:.75rem;color:var(--gray-700)">Ulasan Pengunjung</h4>
        ${commentsHtml}`;
    map.closePopup();
    showModal('modalDetail');
}

function setRating(n) {
    currentRating = n;
    document.querySelectorAll('.star-btn').forEach(b => {
        b.classList.toggle('active', parseInt(b.dataset.star) <= n);
    });
}

function saveReview() {
    if (!currentRating) { alert('Pilih rating terlebih dahulu!'); return; }
    const comment = document.getElementById('commentText').value.trim();
    if (!comment) { alert('Tulis komentar Anda!'); return; }
    const reviewerName = document.getElementById('reviewerName').value.trim();
    if (!reviewerName) { alert('Nama pengulas wajib diisi!'); return; }

    const formData = new FormData();
    formData.append('rating', currentRating);
    formData.append('comment', comment);
    formData.append('reviewer_name', reviewerName);
    formData.append('_token', APP.csrfToken);

    fetch(`${APP.routes.reviewStore}/${detailId}/reviews`, { method: 'POST', body: formData })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            const f = features.find(x => x.id === detailId);
            if (f) {
                f.reviews = f.reviews || [];
                f.reviews.push(data.review);
                f.avg_rating = data.avg_rating;
                f.review_count = data.review_count;
            }
            closeModal('modalDetail');
            setTimeout(() => openDetail(detailId), 100);
            showToast('Ulasan berhasil dikirim!', 'success');
        } else { alert('Gagal kirim ulasan: ' + (data.message || 'Error')); }
    })
    .catch(err => { console.error(err); alert('Terjadi kesalahan, coba lagi.'); });
}

// ─── BASEMAP ──────────────────────────────────────────────────────────────────
function setBasemap(type, btn) {
    if (baseLayers[currentBasemap]) map.removeLayer(baseLayers[currentBasemap]);
    baseLayers[type].addTo(map);
    currentBasemap = type;
    document.querySelectorAll('.basemap-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
}

// ─── FILTER LAYER ─────────────────────────────────────────────────────────────
function filterLayer(type, btn) {
    document.querySelectorAll('.draw-tools .draw-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    drawnItems.clearLayers();
    const filtered = type === 'all' ? features : features.filter(f => f.type === type);
    filtered.forEach(f => renderFeature(f));
    renderFeatureList(type);
}

// ─── FEATURE LIST SIDEBAR ─────────────────────────────────────────────────────
function renderFeatureList(filter = 'all') {
    const list = document.getElementById('featureList');
    const filtered = filter === 'all' ? features : features.filter(f => f.type === filter);
    if (!filtered.length) {
        list.innerHTML = '<div style="text-align:center;padding:1rem;font-size:12px;color:var(--gray-400)">Belum ada feature</div>';
        return;
    }
    const badgeClass = { point: 'badge-point', line: 'badge-line', polygon: 'badge-polygon' };
    const badgeLabel = { point: 'Titik', line: 'Garis', polygon: 'Poligon' };
    list.innerHTML = filtered.map(f => `
        <div class="feature-item" onclick="focusFeature(${f.id})">
            <div class="feature-item-header">
                <span class="feature-type-badge ${badgeClass[f.type]}">${badgeLabel[f.type]}</span>
                <span class="feature-name">${f.name}</span>
            </div>
            <div class="feature-desc">${f.description || 'Tidak ada deskripsi'}</div>
        </div>`).join('');
}

function focusFeature(id) {
    const f = features.find(x => x.id === id);
    if (!f || !f._layer) return;
    if (f.type === 'point') { map.setView([f.latitude, f.longitude], 15); }
    else { map.fitBounds(f._layer.getBounds(), { padding: [40, 40] }); }
    showPopup(f, f._layer);
}

// ─── UPDATE COUNTER ───────────────────────────────────────────────────────────
function updateCounts() {
    document.getElementById('cntPoint').textContent = features.filter(f => f.type === 'point').length;
    document.getElementById('cntLine').textContent = features.filter(f => f.type === 'line').length;
    document.getElementById('cntPolygon').textContent = features.filter(f => f.type === 'polygon').length;
}

// ─── MODAL ────────────────────────────────────────────────────────────────────
function showModal(id) { document.getElementById(id).style.display = 'flex'; }
function closeModal(id) { document.getElementById(id).style.display = 'none'; }

document.addEventListener('click', function (e) {
    ['modalAdd', 'modalEdit', 'modalDetail'].forEach(id => {
        const el = document.getElementById(id);
        if (el && e.target === el) closeModal(id);
    });
});

// ─── PREVIEW FOTO ─────────────────────────────────────────────────────────────
function previewImg(input, previewId) {
    if (!input.files || !input.files[0]) return;
    const reader = new FileReader();
    reader.onload = e => {
        document.getElementById(previewId).innerHTML =
            `<img src="${e.target.result}" style="width:100%;height:150px;object-fit:cover;border-radius:8px">`;
    };
    reader.readAsDataURL(input.files[0]);
}

// ─── HELPER WARNA ─────────────────────────────────────────────────────────────
function getColor(type) {
    return { point: '#3b5bdb', line: '#c8830a', polygon: '#1a5c2e' }[type] || '#888';
}

// ─── TOAST NOTIFIKASI ─────────────────────────────────────────────────────────
function showToast(message, type = 'success') {
    const colors = {
        success: { bg: '#d1fae5', color: '#065f46', border: '#a7f3d0' },
        danger:  { bg: '#fee2e2', color: '#dc2626', border: '#fecaca' },
        info:    { bg: '#dbeafe', color: '#1e40af', border: '#bfdbfe' },
    };
    const c = colors[type] || colors.success;
    const toast = document.createElement('div');
    toast.style.cssText = `position:fixed;bottom:24px;right:24px;z-index:99999;background:${c.bg};color:${c.color};border:1px solid ${c.border};padding:12px 20px;border-radius:10px;font-size:13px;font-weight:500;box-shadow:0 4px 20px rgba(0,0,0,0.15);animation:slideIn .3s ease;`;
    toast.textContent = message;
    const style = document.createElement('style');
    style.textContent = '@keyframes slideIn{from{transform:translateY(20px);opacity:0}to{transform:translateY(0);opacity:1}}';
    document.head.appendChild(style);
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 3000);
}

// ─── HANDLE HASH ──────────────────────────────────────────────────────────────
function handleHashAction() {
    const hash = window.location.hash;
    if (!hash) return;
    const featureMatch = hash.match(/^#feature-(\d+)$/);
    if (featureMatch) {
        const id = parseInt(featureMatch[1]);
        setTimeout(() => focusFeature(id), 1000);
        window.location.hash = '';
        return;
    }
    const editMatch = hash.match(/^#edit-(\d+)$/);
    if (editMatch) {
        const id = parseInt(editMatch[1]);
        setTimeout(() => openEdit(id), 1000);
        window.location.hash = '';
    }
}

// ─── SEARCH FEATURE ───────────────────────────────────────────────────────────
function searchFeature(keyword) {
    const results = document.getElementById('searchResults');
    if (!keyword.trim()) { results.innerHTML = ''; return; }

    const filtered = features.filter(f =>
        f.name.toLowerCase().includes(keyword.toLowerCase()) ||
        (f.description && f.description.toLowerCase().includes(keyword.toLowerCase()))
    );

    if (!filtered.length) {
        results.innerHTML = '<div style="font-size:12px;color:var(--gray-400);text-align:center;padding:8px">Tidak ditemukan</div>';
        return;
    }

    const badgeClass = { point: 'badge-point', line: 'badge-line', polygon: 'badge-polygon' };
    const badgeLabel = { point: 'Titik', line: 'Garis', polygon: 'Poligon' };

    results.innerHTML = filtered.map(f => `
        <div class="feature-item" onclick="focusFeature(${f.id});document.getElementById('searchInput').value='';document.getElementById('searchResults').innerHTML=''"
             style="margin-bottom:6px;background:#f0fdf4;border-color:var(--green-mid)">
            <div class="feature-item-header">
                <span class="feature-type-badge ${badgeClass[f.type]}">${badgeLabel[f.type]}</span>
                <span class="feature-name">${f.name}</span>
            </div>
            <div class="feature-desc">${f.description || 'Tidak ada deskripsi'}</div>
        </div>`).join('');
}

// ─── GESER / EDIT LOKASI FEATURE ─────────────────────────────────────────────
function startMoveFeature() {
    const id = parseInt(document.getElementById('eId').value);
    const f = features.find(x => x.id === id);
    if (!f || !f._layer) return;
    closeModal('modalEdit');

    if (f.type === 'point') {
        f._layer.dragging.enable();
        showToast('Seret marker ke lokasi baru, lokasi otomatis tersimpan.', 'info');
        f._layer.once('dragend', function () {
            const ll = f._layer.getLatLng();
            f.latitude = ll.lat;
            f.longitude = ll.lng;
            const formData = new FormData();
            formData.append('name', f.name);
            formData.append('description', f.description || '');
            formData.append('latitude', ll.lat);
            formData.append('longitude', ll.lng);
            formData.append('_method', 'PUT');
            formData.append('_token', APP.csrfToken);
            fetch(`${APP.routes.featureUpdate}/${id}`, { method: 'POST', body: formData })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    f._layer.dragging.disable();
                    showToast('Lokasi berhasil diperbarui!', 'success');
                }
            });
        });
    } else {
        const editToolbar = new L.EditToolbar.Edit(map, { featureGroup: drawnItems });
        editToolbar.enable();
        showToast('Edit bentuk di peta, lalu klik "Simpan Bentuk".', 'info');
        const saveBtn = document.createElement('div');
        saveBtn.id = 'saveBentukBtn';
        saveBtn.innerHTML = `<button onclick="saveBentuk(${id})" style="position:fixed;bottom:24px;left:50%;transform:translateX(-50%);z-index:9999;padding:12px 28px;background:#1a5c2e;color:#fff;border:none;border-radius:10px;font-size:14px;font-weight:600;cursor:pointer;box-shadow:0 4px 20px rgba(0,0,0,0.2)"><i class="ti ti-check"></i> Simpan Bentuk</button>`;
        document.body.appendChild(saveBtn);
        window._activeEditToolbar = editToolbar;
    }
}

function saveBentuk(id) {
    const f = features.find(x => x.id === id);
    if (!f || !f._layer) return;
    if (window._activeEditToolbar) {
        window._activeEditToolbar.save();
        window._activeEditToolbar.disable();
        window._activeEditToolbar = null;
    }
    const latlngs = f._layer.getLatLngs();
    const newCoords = (latlngs[0] instanceof Array || latlngs[0] instanceof L.LatLng)
        ? (Array.isArray(latlngs[0]) ? latlngs[0] : latlngs).map(ll => [ll.lat, ll.lng])
        : latlngs[0].map(ll => [ll.lat, ll.lng]);
    f.coordinates = newCoords;
    const formData = new FormData();
    formData.append('name', f.name);
    formData.append('description', f.description || '');
    formData.append('coordinates', JSON.stringify(newCoords));
    formData.append('_method', 'PUT');
    formData.append('_token', APP.csrfToken);
    fetch(`${APP.routes.featureUpdate}/${id}`, { method: 'POST', body: formData })
    .then(r => r.json())
    .then(data => { if (data.success) showToast('Bentuk berhasil diperbarui!', 'success'); });
    const btn = document.getElementById('saveBentukBtn');
    if (btn) btn.remove();
}
