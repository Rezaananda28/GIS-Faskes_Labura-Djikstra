<?= $this->extend('layout/user_layout'); ?>
<?= $this->section('content'); ?>

<h2>Peta Sebaran Fasilitas Kesehatan</h2>

<style>
    .map-wrapper {
        position: relative;
        margin-top: 15px;
    }

    .map-area {
        background: white;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 6px 18px rgba(0, 0, 0, .08);
    }

    .map-area #mapPicker {
        height: 600px;
        width: 100%;
        border-radius: 12px;
    }

    .map-search {
        position: absolute;
        top: 2px;
        left: 15px;
        z-index: 1000;
        background: white;
        padding: 10px 15px;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, .15);
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .map-search input {
        border: none;
        outline: none;
        width: 200px;
    }

    .map-search button {
        border: none;
        background: transparent;
        cursor: pointer;
        font-size: 18px;
    }

    .map-legend {
        position: absolute;
        bottom: 40px;
        right: 20px;
        background: white;
        padding: 12px 18px;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, .15);
        font-size: 14px;
        font-weight: 600;
        display: flex;
        flex-direction: column;
        gap: 10px;
        z-index: 1500 !important;
    }

    .legend-item {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .legend-icon {
        width: 18px;
        height: 28px;
    }
</style>

<div class="map-wrapper">

    <!-- SEARCH -->
    <div class="map-search">
        <input type="text" id="searchInput" placeholder="Cari nama faskes...">
        <button id="searchBtn">🔍</button>
    </div>

    <!-- LEGEND -->
    <div class="map-legend">
        <div class="legend-item">
            <img class="legend-icon" src="https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-red.png">
            Rumah Sakit
        </div>
        <div class="legend-item">
            <img class="legend-icon" src="https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-green.png">
            Puskesmas
        </div>
        <div class="legend-item">
            <img class="legend-icon" src="https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-orange.png">
            Klinik
        </div>
    </div>

    <!-- MAP -->
    <div class="map-area">
        <div id="mapPicker"></div>
    </div>
</div>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    let map; // 🌟 global map
    let searchMarkers = [];
    document.addEventListener("DOMContentLoaded", function() {

        const faskesData = <?= json_encode($faskes ?? []) ?>;

        // Inisialisasi map global
        map = L.map('mapPicker').setView([2.45, 99.83], 10);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '© OpenStreetMap'
        }).addTo(map);

        // Batas wilayah
        fetch("<?= base_url('gis/Labuhanbatu-Utara.geojson') ?>")
            .then(res => res.json())
            .then(data => {
                const batasLayer = L.geoJSON(data, {
                    style: {
                        color: "#2563eb",
                        weight: 3,
                        fillOpacity: 0.05
                    }
                }).addTo(map);
                map.fitBounds(batasLayer.getBounds());
            });

        function formatBPJS(val) {
            if (!val) return false;
            val = val.toString().toLowerCase();
            return (val === "1" || val === "ya");
        }

        function getIcon(jenis) {
            let color = "blue";
            if (jenis === "Rumah Sakit") color = "red";
            if (jenis === "Puskesmas") color = "green";
            if (jenis === "Klinik") color = "orange";
            return L.icon({
                iconUrl: `https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-${color}.png`,
                shadowUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-shadow.png',
                iconSize: [25, 41],
                iconAnchor: [12, 41],
                popupAnchor: [1, -34]
            });
        }

        // Tambahkan semua marker faskes
        const bounds = [];
        faskesData.forEach(f => {
            if (f.latitude && f.longitude) {
                const bpjsStatus = formatBPJS(f.bpjs);
                const marker = L.marker([f.latitude, f.longitude], {
                    icon: getIcon(f.jenis_faskes)
                }).addTo(map);
                marker.bindPopup(`
                <div class="popup-modern">
                    <div class="popup-header">${f.nama_faskes}</div>
                    <div class="popup-body">
                        <div class="popup-row">🏥 <b>${f.jenis_faskes}</b></div>
                        <div class="popup-row">📍 ${f.alamat ?? '-'}</div>
                        <div class="popup-row">
                            BPJS :
                            <span class="badge ${bpjsStatus?'badge-success':'badge-danger'}">
                                ${bpjsStatus?'Melayani BPJS':'Non BPJS'}
                            </span>
                        </div>
                    </div>
                </div>
            `);
                bounds.push([f.latitude, f.longitude]);
            }
        });
        if (bounds.length > 0) map.fitBounds(bounds);

        // Picker marker jika mau klik map
        let pickerMarker;
        map.on('click', function(e) {
            const lat = e.latlng.lat.toFixed(6);
            const lng = e.latlng.lng.toFixed(6);
            if (pickerMarker) pickerMarker.setLatLng(e.latlng);
            else pickerMarker = L.marker(e.latlng).addTo(map);
            const latInput = document.querySelector('input[name="lat"]');
            const lngInput = document.querySelector('input[name="lng"]');
            if (latInput && lngInput) {
                latInput.value = lat;
                lngInput.value = lng;
            }
        });

        // 🌟 Fungsi search
        const searchInput = document.getElementById('searchInput');
        const searchBtn = document.getElementById('searchBtn');
        searchBtn.addEventListener('click', function() {
            const query = searchInput.value.trim();
            if (query.length < 1) return;

            // Hapus marker search sebelumnya
            searchMarkers.forEach(m => map.removeLayer(m));
            searchMarkers = [];

            fetch(`/search-faskes?q=${encodeURIComponent(query)}`)
                .then(res => res.json())
                .then(data => {
                    data.forEach(f => {
                        if (f.latitude && f.longitude) {
                            const bpjsStatus = formatBPJS(f.bpjs);
                            const m = L.marker([f.latitude, f.longitude], {
                                    icon: getIcon(f.jenis_faskes)
                                })
                                .addTo(map)
                                .bindPopup(`
                                <div class="popup-modern">
                                    <div class="popup-header">${f.nama_faskes}</div>
                                    <div class="popup-body">
                                        <div class="popup-row">🏥 <b>${f.jenis_faskes}</b></div>
                                        <div class="popup-row">📍 ${f.alamat ?? '-'}</div>
                                        <div class="popup-row">
                                            BPJS :
                                            <span class="badge ${bpjsStatus?'badge-success':'badge-danger'}">
                                                ${bpjsStatus?'Melayani BPJS':'Non BPJS'}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            `);
                            searchMarkers.push(m);
                        }
                    });

                    if (searchMarkers.length > 0) {
                        const group = L.featureGroup(searchMarkers);
                        map.fitBounds(group.getBounds().pad(0.3));
                        searchMarkers[0].openPopup(); // popup pertama langsung terbuka
                    }
                });
        });

        // Optional: tekan Enter untuk search
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') searchBtn.click();
        });
    });
</script>

<?= $this->endSection(); ?>