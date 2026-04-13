<div class="card-map">
    <div id="mapPicker"></div>
</div>


<style>
    .card-map {
        background: #fff;
        padding: 20px;
        border-radius: 14px;
        box-shadow: 0 4px 18px rgba(0, 0, 0, .08);
        margin-top: 20px;
    }

    #mapPicker {
        height: 450px;
        border-radius: 12px;
    }

    .leaflet-popup-content-wrapper {
        border-radius: 12px;
        padding: 0;
        overflow: hidden;
    }

    .popup-modern {
        font-family: system-ui;
        min-width: 230px;
    }

    .popup-header {
        background: #2563eb;
        color: white;
        padding: 10px 14px;
        font-weight: 600;
        font-size: 15px;
    }

    .popup-body {
        padding: 12px 14px;
        font-size: 13px;
    }

    .popup-row {
        margin-bottom: 6px;
    }

    .badge {
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .badge-success {
        background: #dcfce7;
        color: #166534;
    }

    .badge-danger {
        background: #fee2e2;
        color: #991b1b;
    }
</style>

<script>
    document.addEventListener("DOMContentLoaded", function() {

        const faskesData = <?= json_encode($faskes ?? []) ?>;
        const map = L.map('mapPicker').setView([2.45, 99.83], 10);

        L.tileLayer("/labura_faskes/{z}/{x}/{y}.png", {
            minZoom: 5,
            maxZoom: 14,
            attribution: "Map QGIS"
        }).addTo(map);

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

        const bounds = [];
        faskesData.forEach(f => {
            if (f.latitude && f.longitude) {
                const bpjsStatus = formatBPJS(f.bpjs);
                const marker = L.marker(
                    [f.latitude, f.longitude], {
                        icon: getIcon(f.jenis_faskes)
                    }
                ).addTo(map);
                marker.bindPopup(`
                <div class="popup-modern">
                    <div class="popup-header">
                        ${f.nama_faskes}
                    </div>
                    <div class="popup-body">
                        <div class="popup-row">
                            🏥 <b>${f.jenis_faskes}</b>
                        </div>
                        <div class="popup-row">
                            📍 ${f.alamat ?? '-'}
                        </div>
                        <div class="popup-row">
                            BPJS :
                            <span class="badge ${bpjsStatus ? 'badge-success':'badge-danger'}">
                                ${bpjsStatus ? 'Melayani BPJS' : 'Non BPJS'}
                            </span>
                        </div>
                    </div>
                </div>
            `);
                bounds.push([f.latitude, f.longitude]);
            }
        });
        if (bounds.length > 0) {
            map.fitBounds(bounds);
        }
        let pickerMarker;
        map.on('click', function(e) {
            const lat = e.latlng.lat.toFixed(6);
            const lng = e.latlng.lng.toFixed(6);
            if (pickerMarker) {
                pickerMarker.setLatLng(e.latlng);
            } else {
                pickerMarker = L.marker(e.latlng).addTo(map);
            }
            const latInput = document.querySelector('input[name="lat"]');
            const lngInput = document.querySelector('input[name="lng"]');
            if (latInput && lngInput) {
                latInput.value = lat;
                lngInput.value = lng;
            }
        });
    });
</script>