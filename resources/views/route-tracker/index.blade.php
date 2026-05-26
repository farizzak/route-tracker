<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Route Tracker</title>
    <link rel="icon" type="image/png" href="{{ asset('Route_tracker_logo.png') }}">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
    <style>
        :root {
            --bg: #f2f7fb;
            --card: rgba(255, 255, 255, 0.82);
            --muted: #53647c;
            --text: #0d1a2d;
            --accent: #0f766e;
            --accent-2: #0ea5a3;
            --accent-soft: #cffafe;
            --line: rgba(142, 170, 204, 0.35);
            --danger: #dc2626;
            --warning: #b45309;
            --shadow: 0 18px 40px rgba(15, 23, 42, 0.12);
            --radius: 20px;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            background:
                radial-gradient(circle at 8% -10%, rgba(14, 165, 163, 0.36) 0%, transparent 42%),
                radial-gradient(circle at 88% 110%, rgba(56, 189, 248, 0.27) 0%, transparent 44%),
                linear-gradient(130deg, #f8fbff 0%, #eaf4ff 48%, #edf7f6 100%),
                var(--bg);
            color: var(--text);
            font-family: "Avenir Next", "Segoe UI", "Trebuchet MS", Tahoma, Geneva, Verdana, sans-serif;
        }
        .page {
            min-height: 100vh;
            display: grid;
            grid-template-columns: minmax(320px, 410px) 1fr;
            gap: 20px;
            padding: 20px;
        }
        .panel {
            background: var(--card);
            border-radius: var(--radius);
            border: 1px solid var(--line);
            padding: 18px;
            box-shadow: var(--shadow);
            backdrop-filter: blur(14px);
            overflow: auto;
        }
        h1 {
            margin: 0 0 6px;
            font-size: 1.46rem;
            letter-spacing: 0.4px;
            color: #0a3b44;
        }
        .subtitle {
            margin: 0 0 16px;
            color: var(--muted);
            font-size: 0.88rem;
            line-height: 1.5;
        }
        .input-group { margin-bottom: 12px; }
        label {
            display: block;
            font-size: 0.85rem;
            color: #334155;
            margin-bottom: 6px;
            font-weight: 600;
        }
        input[type="text"] {
            width: 100%;
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 10px 12px;
            font-size: 0.9rem;
            background: rgba(255, 255, 255, 0.88);
            transition: border-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
        }
        input[type="text"]:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(14, 165, 163, 0.16);
            transform: translateY(-1px);
        }
        .actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
            margin-top: 8px;
        }
        button {
            border: none;
            border-radius: 10px;
            padding: 10px 12px;
            font-size: 0.86rem;
            cursor: pointer;
            font-weight: 600;
            transition: transform 0.18s ease, box-shadow 0.2s ease, filter 0.2s ease;
        }
        button:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 18px rgba(15, 23, 42, 0.12);
        }
        button:active {
            transform: translateY(0);
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.12);
        }
        .btn-primary {
            background: linear-gradient(135deg, var(--accent), #0d9488 55%, #0b6e78 100%);
            color: #fff;
        }
        .btn-light {
            background: linear-gradient(180deg, #f8fbff 0%, #eaf1f8 100%);
            color: #0f172a;
        }
        .btn-danger {
            background: linear-gradient(180deg, #fff1f1 0%, #fee2e2 100%);
            color: #b91c1c;
        }
        .has-tooltip {
            position: relative;
        }
        .has-tooltip::after {
            content: attr(data-tooltip);
            position: absolute;
            left: 50%;
            bottom: calc(100% + 8px);
            transform: translateX(-50%) translateY(4px);
            background: #0f172a;
            color: #fff;
            padding: 6px 8px;
            border-radius: 8px;
            font-size: 0.72rem;
            white-space: nowrap;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.16s ease, transform 0.16s ease;
            z-index: 30;
        }
        .has-tooltip:hover::after {
            opacity: 1;
            transform: translateX(-50%) translateY(0);
        }
        .btn-locate-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 40px;
            padding: 8px;
        }
        .btn-locate-icon svg {
            width: 18px;
            height: 18px;
            fill: currentColor;
        }
        .map-wrap {
            position: relative;
        }
        .locate-fab {
            position: absolute;
            top: 12px;
            right: 12px;
            z-index: 500;
            width: 42px;
            height: 42px;
            border-radius: 12px;
            border: 1px solid rgba(15, 118, 110, 0.28);
            background: rgba(255, 255, 255, 0.92);
            color: #0f766e;
            box-shadow: 0 10px 22px rgba(15, 23, 42, 0.16);
            backdrop-filter: blur(8px);
        }
        .locate-fab:hover {
            background: #ffffff;
            color: #0b6e78;
        }
        #map {
            width: 100%;
            height: calc(100vh - 40px);
            border-radius: var(--radius);
            border: 1px solid var(--line);
            box-shadow: var(--shadow);
        }
        .card {
            margin-top: 14px;
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 12px;
            background: linear-gradient(150deg, #fbfeff 0%, #f0f8ff 52%, #ebfbf9 100%);
        }
        .metric {
            margin: 0;
            font-size: 1.45rem;
            font-weight: 700;
            color: #0a6f6a;
        }
        .small {
            margin: 4px 0 0;
            color: var(--muted);
            font-size: 0.82rem;
        }
        .location-list {
            margin: 12px 0 0;
            display: grid;
            gap: 8px;
            max-height: 240px;
            overflow: auto;
            padding-right: 2px;
        }
        .location-item {
            background: rgba(255, 255, 255, 0.86);
            border: 1px solid var(--line);
            border-radius: 10px;
            padding: 10px;
            transition: transform 0.18s ease, box-shadow 0.2s ease;
        }
        .location-item:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 18px rgba(15, 23, 42, 0.08);
        }
        .location-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            margin-bottom: 6px;
        }
        .location-tag {
            background: var(--accent-soft);
            color: #065f46;
            border-radius: 999px;
            font-size: 0.74rem;
            padding: 3px 8px;
            font-weight: 700;
        }
        .location-actions {
            display: flex;
            gap: 6px;
        }
        .mini-btn {
            border: 1px solid var(--line);
            background: #f3f8fc;
            color: #334155;
            border-radius: 8px;
            padding: 5px 8px;
            font-size: 0.75rem;
            font-weight: 700;
            cursor: pointer;
        }
        .mini-btn:hover {
            background: #e8f2fb;
        }
        .location-address {
            font-size: 0.8rem;
            line-height: 1.35;
            color: #334155;
        }
        .location-coord {
            margin-top: 4px;
            font-size: 0.72rem;
            color: #64748b;
        }
        ul {
            margin: 8px 0 0;
            padding-left: 18px;
            color: #334155;
            font-size: 0.86rem;
        }
        .search-result-list {
            margin: 6px 0 0;
            padding: 0;
            list-style: none;
            max-height: 150px;
            overflow: auto;
            border: 1px solid var(--line);
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.9);
        }
        .search-result-list li {
            padding: 8px 10px;
            border-bottom: 1px solid #edf2f7;
            cursor: pointer;
            font-size: 0.84rem;
        }
        .search-result-list li:hover {
            background: #f1f5f9;
        }
        .search-result-list li:last-child {
            border-bottom: none;
        }
        .status {
            min-height: 20px;
            margin-top: 10px;
            font-size: 0.84rem;
            font-weight: 600;
        }
        .status.error { color: var(--danger); }
        .status.success { color: #0f766e; }
        .status.warning { color: var(--warning); }
        .leaflet-container {
            font-family: "Avenir Next", "Segoe UI", sans-serif;
        }
        @media (max-width: 920px) {
            .page {
                grid-template-columns: 1fr;
                padding: 14px;
                gap: 12px;
            }
            #map {
                height: 60vh;
            }
        }
    </style>
</head>
<body>
    <main class="page">
        <section class="panel">
            <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;margin-bottom:6px;">
            <h1>Multi Route Tracker</h1>
            <span style="font-size:.72rem;font-weight:700;color:#0f766e;background:var(--accent-soft);padding:4px 9px;border-radius:999px;border:1px solid rgba(14,165,163,.25);">LIVE MAP</span>
            </div>
            <p class="subtitle">
                Pilih titik pada peta untuk membentuk rute (A -> C -> D -> B), lihat total jarak real-time, lalu simpan.
            </p>

            <div class="input-group">
                <label for="route-name">Nama Rute (opsional)</label>
                <input type="text" id="route-name" placeholder="Contoh: Distribusi Bandung Timur">
            </div>

            <div class="input-group">
                <label for="location-search">Cari Lokasi</label>
                <input type="text" id="location-search" placeholder="Cari alamat atau nama tempat">
                <ul id="search-results" class="search-result-list"></ul>
            </div>

            <div class="actions">
                <button class="btn-primary" id="calculate-route">Hitung Rute</button>
                <button class="btn-light" id="save-route">Simpan Rute</button>
                <button class="btn-light" id="undo-point">Hapus Titik Terakhir</button>
                <button class="btn-danger" id="reset-route">Reset Semua</button>
            </div>

            <div class="card">
                <p class="metric" id="total-distance">0.00 KM</p>
                <p class="small" id="point-count">0 titik dipilih</p>
                <div class="location-list" id="location-list"></div>
            </div>

            <div class="status" id="status-text"></div>
        </section>

        <section class="map-wrap">
            <button class="has-tooltip btn-locate-icon locate-fab" id="locate-me" type="button" data-tooltip="Tampilkan lokasi ku" aria-label="Tampilkan lokasi ku">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M21.8 2.2a1 1 0 0 0-1.04-.24L3.76 8.76a1 1 0 0 0 .08 1.89l7.08 2.24 2.24 7.08a1 1 0 0 0 1.89.08l6.8-17a1 1 0 0 0-.05-.85zM12 12l-5.37-1.7L18.9 5.1 13.7 17.37 12 12z"/>
                </svg>
            </button>
            <div id="map"></div>
        </section>
    </main>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        let map;
        let routeLine = null;
        let markers = [];
        let locations = [];
        let segmentCache = [];
        let editLocationIndex = null;
        let userLocationMarker = null;
        let userAccuracyCircle = null;
        let locationWatcherId = null;
        let latestUserPosition = null;
        let hasAddedInitialTrackedPoint = false;

        const totalDistanceEl = document.getElementById('total-distance');
        const pointCountEl = document.getElementById('point-count');
        const statusTextEl = document.getElementById('status-text');
        const locationSearchInput = document.getElementById('location-search');
        const searchResultsEl = document.getElementById('search-results');
        const routeNameInput = document.getElementById('route-name');
        const locationListEl = document.getElementById('location-list');

        function setStatus(message, type = '') {
            statusTextEl.textContent = message;
            statusTextEl.className = 'status' + (type ? ' ' + type : '');
        }

        function renderPointsInfo() {
            pointCountEl.textContent = `${locations.length} titik dipilih`;
        }

        function renderLocationList() {
            locationListEl.innerHTML = '';
            if (!locations.length) {
                const empty = document.createElement('div');
                empty.className = 'small';
                empty.textContent = 'Belum ada lokasi yang dipilih.';
                locationListEl.appendChild(empty);
                return;
            }

            locations.forEach((location, index) => {
                const item = document.createElement('div');
                item.className = 'location-item';

                const isEditing = editLocationIndex === index;
                item.innerHTML = `
                    <div class="location-head">
                        <span class="location-tag">Titik ${index + 1}${isEditing ? ' (Sedang Diganti)' : ''}</span>
                        <div class="location-actions">
                            <button type="button" class="mini-btn" data-action="edit" data-index="${index}">Ganti</button>
                            <button type="button" class="mini-btn" data-action="remove" data-index="${index}">Hapus</button>
                        </div>
                    </div>
                    <div class="location-address">${location.address || '-'}</div>
                    <div class="location-coord">Lat: ${location.lat.toFixed(6)} | Lng: ${location.lng.toFixed(6)}</div>
                `;
                locationListEl.appendChild(item);
            });
        }

        function renderSegments(segments, totalKm) {
            totalDistanceEl.textContent = `${totalKm.toFixed(2)} KM`;
        }

        function updateUserLocation(lat, lng, accuracy) {
            const position = [lat, lng];
            latestUserPosition = { lat, lng };

            if (!userLocationMarker) {
                userLocationMarker = L.circleMarker(position, {
                    radius: 9,
                    color: '#0b7285',
                    weight: 2,
                    fillColor: '#22d3ee',
                    fillOpacity: 0.9,
                }).addTo(map);
            } else {
                userLocationMarker.setLatLng(position);
            }

            if (!userAccuracyCircle) {
                userAccuracyCircle = L.circle(position, {
                    radius: accuracy || 30,
                    color: '#22d3ee',
                    weight: 1,
                    fillColor: '#67e8f9',
                    fillOpacity: 0.14,
                }).addTo(map);
            } else {
                userAccuracyCircle.setLatLng(position);
                userAccuracyCircle.setRadius(accuracy || 30);
            }
        }

        function handleGeolocationError(error) {
            if (!error) {
                setStatus('Lokasi tidak bisa didapatkan saat ini.', 'error');
                return;
            }

            if (error.code === error.PERMISSION_DENIED) {
                setStatus('Izin lokasi ditolak. Aktifkan permission lokasi di browser.', 'error');
                return;
            }
            if (error.code === error.POSITION_UNAVAILABLE) {
                setStatus('Informasi lokasi tidak tersedia. Coba lagi.', 'error');
                return;
            }
            if (error.code === error.TIMEOUT) {
                setStatus('Mengambil lokasi melebihi batas waktu. Coba lagi.', 'error');
                return;
            }

            setStatus('Gagal mengambil lokasi perangkat.', 'error');
        }

        function startAutoTrackingLocation() {
            if (!navigator.geolocation) {
                setStatus('Browser tidak mendukung geolocation.', 'error');
                return;
            }

            if (latestUserPosition) {
                map.setView([latestUserPosition.lat, latestUserPosition.lng], 15);
            } else {
                setStatus('Mencari lokasi perangkat...', 'warning');
            }

            navigator.geolocation.getCurrentPosition(
                async (position) => {
                    const { latitude, longitude, accuracy } = position.coords;
                    updateUserLocation(latitude, longitude, accuracy);
                    map.setView([latitude, longitude], 15);

                    if (!hasAddedInitialTrackedPoint) {
                        await addLocation({ lat: latitude, lng: longitude }, 'Lokasi Saya (Awal Tracking)');
                        hasAddedInitialTrackedPoint = true;
                        setStatus('Lokasi ditemukan. Titik awal otomatis ditambahkan.', 'success');
                        return;
                    }

                    setStatus('Lokasi ditemukan. Tracking aktif.', 'success');
                },
                (error) => handleGeolocationError(error),
                { enableHighAccuracy: true, timeout: 12000, maximumAge: 0 }
            );

            if (locationWatcherId === null) {
                locationWatcherId = navigator.geolocation.watchPosition(
                    (position) => {
                        const { latitude, longitude, accuracy } = position.coords;
                        updateUserLocation(latitude, longitude, accuracy);
                    },
                    (error) => handleGeolocationError(error),
                    { enableHighAccuracy: true, timeout: 15000, maximumAge: 5000 }
                );
            }
        }

        function updateMarkers() {
            markers.forEach((marker) => map.removeLayer(marker));
            markers = locations.map((location, index) => {
                const marker = L.marker([location.lat, location.lng]).addTo(map);
                marker.bindTooltip(`${index + 1}`, { permanent: true, direction: 'top', offset: [0, -12] });
                return marker;
            });
            renderPointsInfo();
            renderLocationList();
        }

        async function resolveAddress(latLng) {
            const url = `https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${latLng.lat}&lon=${latLng.lng}`;
            try {
                const response = await fetch(url, {
                    headers: { 'Accept': 'application/json' },
                });
                const result = await response.json();
                return result.display_name || `${latLng.lat.toFixed(6)}, ${latLng.lng.toFixed(6)}`;
            } catch (error) {
                return `${latLng.lat.toFixed(6)}, ${latLng.lng.toFixed(6)}`;
            }
        }

        async function addLocation(latLng, formattedAddress = null) {
            const lat = Number(latLng.lat);
            const lng = Number(latLng.lng);
            const address = formattedAddress || await resolveAddress({ lat, lng });
            if (editLocationIndex !== null) {
                locations[editLocationIndex] = { lat, lng, address };
                setStatus(`Titik ${editLocationIndex + 1} berhasil diganti.`, 'success');
                editLocationIndex = null;
            } else {
                locations.push({ lat, lng, address });
                setStatus('Titik berhasil ditambahkan.', 'success');
            }
            segmentCache = [];
            renderSegments([], 0);
            if (routeLine) {
                map.removeLayer(routeLine);
                routeLine = null;
            }
            updateMarkers();
        }

        async function calculateRoute() {
            if (locations.length < 2) {
                setStatus('Minimal pilih 2 titik lokasi untuk menghitung rute.', 'error');
                return;
            }

            const coordinates = locations.map((location) => `${location.lng},${location.lat}`).join(';');
            const url = `https://router.project-osrm.org/route/v1/driving/${coordinates}?overview=full&geometries=geojson&steps=false`;

            try {
                const response = await fetch(url);
                const result = await response.json();

                if (!response.ok || result.code !== 'Ok' || !result.routes || !result.routes.length) {
                    setStatus('Gagal menghitung rute. Coba ubah titik yang dipilih.', 'error');
                    return;
                }

                const route = result.routes[0];
                const segments = route.legs.map((leg, index) => ({
                    from: locations[index].address || `Titik ${index + 1}`,
                    to: locations[index + 1].address || `Titik ${index + 2}`,
                    distance_km: leg.distance / 1000,
                }));

                if (routeLine) {
                    map.removeLayer(routeLine);
                }
                routeLine = L.polyline(
                    route.geometry.coordinates.map((coord) => [coord[1], coord[0]]),
                    { color: '#0f766e', weight: 5, opacity: 0.85 }
                ).addTo(map);
                map.fitBounds(routeLine.getBounds(), { padding: [30, 30] });

                segmentCache = segments;
                renderSegments(segments, route.distance / 1000);
                setStatus('Rute berhasil dihitung.', 'success');
            } catch (error) {
                setStatus('Gagal menghitung rute. Periksa koneksi internet.', 'error');
            }
        }

        function resetRoute() {
            locations = [];
            segmentCache = [];
            editLocationIndex = null;
            hasAddedInitialTrackedPoint = false;
            updateMarkers();
            if (routeLine) {
                map.removeLayer(routeLine);
                routeLine = null;
            }
            renderSegments([], 0);
            searchResultsEl.innerHTML = '';
            locationSearchInput.value = '';
            setStatus('Semua titik dan rute telah di-reset.');
        }

        function undoPoint() {
            if (!locations.length) {
                setStatus('Tidak ada titik untuk dihapus.', 'error');
                return;
            }
            locations.pop();
            segmentCache = [];
            editLocationIndex = null;
            updateMarkers();
            if (routeLine) {
                map.removeLayer(routeLine);
                routeLine = null;
            }
            renderSegments([], 0);
            setStatus('Titik terakhir dihapus.');
        }

        function renderSearchResults(results) {
            searchResultsEl.innerHTML = '';
            results.forEach((result) => {
                const item = document.createElement('li');
                item.textContent = result.display_name;
                item.addEventListener('click', async () => {
                    const lat = Number(result.lat);
                    const lng = Number(result.lon);
                    map.setView([lat, lng], 13);
                    await addLocation({ lat, lng }, result.display_name);
                    searchResultsEl.innerHTML = '';
                    locationSearchInput.value = '';
                });
                searchResultsEl.appendChild(item);
            });
        }

        function removeLocationByIndex(index) {
            locations.splice(index, 1);
            segmentCache = [];
            editLocationIndex = null;
            if (routeLine) {
                map.removeLayer(routeLine);
                routeLine = null;
            }
            renderSegments([], 0);
            updateMarkers();
            setStatus('Titik berhasil dihapus.', 'success');
        }

        function startEditLocation(index) {
            editLocationIndex = index;
            renderLocationList();
            setStatus(`Mode ganti aktif untuk Titik ${index + 1}. Klik peta atau pilih dari pencarian.`, 'warning');
        }

        async function searchLocation(query) {
            if (query.length < 3) {
                searchResultsEl.innerHTML = '';
                return;
            }
            const encoded = encodeURIComponent(query);
            const url = `https://nominatim.openstreetmap.org/search?format=jsonv2&addressdetails=1&limit=5&q=${encoded}`;
            try {
                const response = await fetch(url, {
                    headers: { 'Accept': 'application/json' },
                });
                const results = await response.json();
                renderSearchResults(Array.isArray(results) ? results : []);
            } catch (error) {
                setStatus('Gagal mencari lokasi.', 'error');
            }
        }

        async function saveRoute() {
            if (locations.length < 2 || !segmentCache.length) {
                setStatus('Hitung rute terlebih dahulu sebelum menyimpan.', 'error');
                return;
            }

            const totalDistanceKm = segmentCache.reduce((carry, segment) => carry + segment.distance_km, 0);
            const payload = {
                route_name: routeNameInput.value.trim() || null,
                total_distance_km: Number(totalDistanceKm.toFixed(3)),
                locations,
                segments: segmentCache.map((segment) => ({
                    from: segment.from,
                    to: segment.to,
                    distance_km: Number(segment.distance_km.toFixed(3)),
                })),
            };

            try {
                const response = await fetch('{{ route('route-tracker.store') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify(payload),
                });
                const result = await response.json();
                if (!response.ok) {
                    setStatus(result.message || 'Gagal menyimpan rute.', 'error');
                    return;
                }
                setStatus(`${result.message} ID: ${result.id}`, 'success');
            } catch (error) {
                setStatus('Terjadi error jaringan saat menyimpan rute.', 'error');
            }
        }

        function initializeMap() {
            map = L.map('map', {
                center: [-6.2088, 106.8456],
                zoom: 10,
            });
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors',
                maxZoom: 19,
            }).addTo(map);

            map.on('click', async (event) => {
                await addLocation({ lat: event.latlng.lat, lng: event.latlng.lng });
            });

            let debounceTimer;
            locationSearchInput.addEventListener('input', (event) => {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(() => searchLocation(event.target.value.trim()), 350);
            });

            locationListEl.addEventListener('click', (event) => {
                const button = event.target.closest('button[data-action]');
                if (!button) {
                    return;
                }

                const action = button.getAttribute('data-action');
                const index = Number(button.getAttribute('data-index'));
                if (Number.isNaN(index)) {
                    return;
                }

                if (action === 'edit') {
                    startEditLocation(index);
                }
                if (action === 'remove') {
                    removeLocationByIndex(index);
                }
            });

            document.getElementById('calculate-route').addEventListener('click', calculateRoute);
            document.getElementById('reset-route').addEventListener('click', resetRoute);
            document.getElementById('undo-point').addEventListener('click', undoPoint);
            document.getElementById('save-route').addEventListener('click', saveRoute);
            document.getElementById('locate-me').addEventListener('click', startAutoTrackingLocation);
        }

        initializeMap();
        renderLocationList();
        setStatus('Peta OpenStreetMap siap digunakan.', 'success');
    </script>
</body>
</html>
