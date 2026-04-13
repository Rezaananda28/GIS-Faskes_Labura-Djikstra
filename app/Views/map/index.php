<!doctype html>
<html>

<head>
    <meta charset="utf-8" />
    <title>Rute Faskes Terdekat</title>

    <link rel="stylesheet"
        href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    <style>
        /* ================= GLOBAL ================= */

        * {
            box-sizing: border-box
        }

        body {
            margin: 0;
            font-family: Arial;
            background: #f4f6f9;
            overflow: hidden;
        }

        /* ================= TOPBAR ================= */

        .topbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 60px;
            background: #2f4050;
            color: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px;
            z-index: 1000;
        }

        .topbar .title {
            font-weight: bold;
        }

        .login-btn {
            background: #1ab394;
            padding: 8px 14px;
            border-radius: 6px;
            color: white;
            text-decoration: none;
        }

        /* ================= SIDEBAR MENU ================= */

        .menu-sidebar {
            position: fixed;
            top: 60px;
            left: 0;
            width: 220px;
            height: calc(100vh - 60px);
            background: #2f4050;
            color: white;
            padding: 20px;
        }

        .menu-sidebar a {
            display: block;
            color: white;
            padding: 10px;
            margin: 10px 0;
            text-decoration: none;
            border-radius: 5px;
        }

        .menu-sidebar a:hover {
            background: #1ab394;
        }

        /* ================= MAIN AREA ================= */

        .main {
            margin-left: 220px;
            margin-top: 60px;
            height: calc(100vh - 60px);
            display: flex;
        }

        /* ================= GIS SIDEBAR ================= */

        .gis-sidebar {
            width: 340px;
            background: #fff;
            border-right: 1px solid #e5e5e5;
            padding: 20px;
            overflow: auto;
        }

        /* ================= MAP ================= */

        #map {
            flex: 1;
        }

        /* ================= LEGEND ================= */

        .legend-box {
            background: #f9fafc;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 20px;
            border: 1px solid #e6e6e6;
        }

        .legend-item {
            display: flex;
            align-items: center;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .legend-item img {
            width: 18px;
            margin-right: 8px;
        }

        /* ================= BUTTON ================= */

        button {
            width: 100%;
            padding: 12px;
            margin-top: 10px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
        }

        .btn-primary {
            background: #2563eb;
            color: white;
        }

        .btn-danger {
            background: #ef4444;
            color: white;
        }

        /* ================= STATUS ================= */

        .status {
            margin-top: 20px;
            padding: 14px;
            background: #f3f4f6;
            border-radius: 10px;
        }

        /* ================= LOADING ================= */

        .loading {
            display: none;
            text-align: center;
        }

        .spinner {
            width: 28px;
            height: 28px;
            border: 4px solid #ddd;
            border-top: 4px solid #2563eb;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: auto;
        }

        @keyframes spin {
            100% {
                transform: rotate(360deg)
            }
        }
    </style>
</head>

<body>

    <!-- ================= TOPBAR ================= -->
    <div class="topbar">
        <div class="title">LABURACARE</div>
        <a href="/login" class="login-btn">Login</a>
    </div>

    <!-- ================= SIDEBAR MENU ================= -->
    <div class="menu-sidebar">
        <a href="/">Dashboard</a>
        <a href="/peta-wilayah">Peta Wilayah</a>
        <a href="/faskes-terdekat">Faskes Terdekat</a>
    </div>

    <!-- ================= MAIN ================= -->
    <div class="main">

        <!-- GIS CONTROL -->
        <div class="gis-sidebar">

            <h3>📍 Pencarian Faskes</h3>

            <button class="btn-primary" onclick="aktifkanPilihLokasi()">
                Pilih Lokasi Awal
            </button>

            <button class="btn-danger" onclick="resetMap()">
                Reset
            </button>

            <div class="status" id="status">
                Klik tombol untuk memilih lokasi awal.
            </div>

            <div class="loading" id="loading">
                <div class="spinner"></div>
                <small>Mencari rute terbaik...</small>
            </div>

        </div>

        <!-- MAP -->
        <div id="map"></div>

    </div>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>




    <script>
        let map = L.map("map").setView([2.33349, 99.63776], 12);

        L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png")
            .addTo(map);

        /* ================= GLOBAL ================= */

        let pilihMode = false;
        let graph = {};
        let routeLayer = null;
        let userMarker = null;
        let faskesData = [];

        const statusBox = document.getElementById("status");

        /* ================= ICON ================= */

        function makeIcon(color) {
            return new L.Icon({
                iconUrl: `https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-${color}.png`,
                shadowUrl: "https://unpkg.com/leaflet@1.7.1/dist/images/marker-shadow.png",
                iconSize: [25, 41],
                iconAnchor: [12, 41]
            });
        }

        const iconRS = makeIcon("red");
        const iconPuskesmas = makeIcon("green");
        const iconKlinik = makeIcon("orange");

        /* ================= LOAD BATAS ================= */

        fetch("/gis/Labuhanbatu-Utara.geojson")
            .then(r => r.json())
            .then(d => {
                L.geoJSON(d, {
                    style: {
                        color: "blue",
                        weight: 3,
                        fillOpacity: 0
                    }
                }).addTo(map);
            });

        /* ================= LOAD JALAN → GRAPH ================= */

        fetch("/gis/gis-jln_labura.geojson")
            .then(r => r.json())
            .then(data => {

                L.geoJSON(data, {
                    style: {
                        color: "#555",
                        weight: 2
                    }
                }).addTo(map);

                data.features.forEach(f => {
                    let g = f.geometry;

                    if (g.type === "LineString") processLine(g.coordinates);
                    if (g.type === "MultiLineString")
                        g.coordinates.forEach(l => processLine(l));
                });

                console.log("TOTAL NODE GRAPH:", Object.keys(graph).length);
            });

        function processLine(coords) {

            for (let i = 0; i < coords.length - 1; i++) {

                let a = coords[i].join(",");
                let b = coords[i + 1].join(",");

                let dist = map.distance(
                    [coords[i][1], coords[i][0]],
                    [coords[i + 1][1], coords[i + 1][0]]
                );

                graph[a] ??= {};
                graph[b] ??= {};

                graph[a][b] = dist;
                graph[b][a] = dist;
            }
        }

        /* ================= LOAD FASKES ================= */

        fetch("/gis/faskes.geojson")
            .then(r => r.json())
            .then(data => {

                data.features.forEach(f => {

                    let c = f.geometry.coordinates;
                    let p = f.properties;

                    let faskes = {
                        nama: p.field_3,
                        jenis: p.field_5,
                        alamat: p.field_7,
                        bpjs: p.field_6,
                        lat: c[1],
                        lng: c[0]
                    };

                    faskesData.push(faskes);

                    let icon = iconKlinik;
                    if (faskes.jenis.toLowerCase().includes("rumah"))
                        icon = iconRS;
                    else if (faskes.jenis.toLowerCase().includes("puskesmas"))
                        icon = iconPuskesmas;

                    L.marker([faskes.lat, faskes.lng], {
                            icon
                        })
                        .addTo(map)
                        .bindPopup(`
            <b>${faskes.nama}</b><br>
            ${faskes.jenis}<br>
            ${faskes.alamat}<br>
            BPJS: <b>${faskes.bpjs}</b>
        `);
                });

                console.log("Faskes:", faskesData.length);
            });

        /* ================= DIJKSTRA (FAST VERSION) ================= */

        function dijkstra(start) {

            let dist = {},
                prev = {},
                visited = new Set();

            Object.keys(graph).forEach(n => dist[n] = Infinity);
            dist[start] = 0;

            let pq = [
                [0, start]
            ];

            while (pq.length) {

                pq.sort((a, b) => a[0] - b[0]);
                let [d, node] = pq.shift();

                if (visited.has(node)) continue;
                visited.add(node);

                for (let nb in graph[node]) {
                    let nd = d + graph[node][nb];
                    if (nd < dist[nb]) {
                        dist[nb] = nd;
                        prev[nb] = node;
                        pq.push([nd, nb]);
                    }
                }
            }

            return {
                dist,
                prev,
                visitedCount: visited.size,
                totalNode: Object.keys(graph).length
            };
        }

        /* ================= UTIL ================= */

        function buildPath(prev, end) {
            let path = [];
            let u = end;

            while (u) {
                let c = u.split(",");
                path.unshift([+c[1], +c[0]]);
                u = prev[u];
            }
            return path;
        }

        function nearestNode(lat, lng) {

            let min = Infinity,
                near = null;

            for (let n in graph) {
                let c = n.split(",");
                let d = map.distance([lat, lng], [c[1], c[0]]);
                if (d < min) {
                    min = d;
                    near = n;
                }
            }
            return near;
        }

        function countEdges() {
            let total = 0;
            for (let n in graph)
                total += Object.keys(graph[n]).length;
            return total / 2;
        }

        /* ================= PILIH LOKASI ================= */

        function aktifkanPilihLokasi() {
            pilihMode = true;
            statusBox.innerHTML = "Klik lokasi pada peta...";
        }

        /* ================= MAP CLICK ================= */

        map.on("click", function(e) {

            if (!pilihMode) return;
            pilihMode = false;

            if (userMarker) map.removeLayer(userMarker);

            userMarker = L.marker(e.latlng)
                .addTo(map)
                .bindPopup("Lokasi Anda")
                .openPopup();

            statusBox.innerHTML = "Menghitung Dijkstra...";
            document.getElementById("loading").style.display = "block";

            setTimeout(() => {

                let start = nearestNode(e.latlng.lat, e.latlng.lng);

                let result = dijkstra(start);

                let terbaik = null;
                let jarakTerbaik = Infinity;
                let nodeTujuan = null;

                faskesData.forEach(f => {

                    let endNode = nearestNode(f.lat, f.lng);
                    let jarak = result.dist[endNode];

                    if (jarak < jarakTerbaik) {
                        jarakTerbaik = jarak;
                        terbaik = f;
                        nodeTujuan = endNode;
                    }
                });

                document.getElementById("loading").style.display = "none";

                if (!terbaik || jarakTerbaik === Infinity) {
                    statusBox.innerHTML = "❌ Rute tidak ditemukan";
                    return;
                }

                let route = buildPath(result.prev, nodeTujuan);

                routeLayer && map.removeLayer(routeLayer);

                routeLayer = L.polyline(route, {
                    color: "blue",
                    weight: 5
                }).addTo(map);

                /* ===== HASIL FINAL ===== */

                statusBox.innerHTML =
                    `✅ <b>Faskes Terdekat (Algoritma Dijkstra)</b><br><br>
<b>${terbaik.nama}</b><br>
Jenis: ${terbaik.jenis}<br>
Alamat: ${terbaik.alamat}<br>
BPJS: <b>${terbaik.bpjs}</b><br><br>

📏 Jarak Rute: ${(jarakTerbaik/1000).toFixed(2)} km<br><br>

📊 <b>Statistik Graph</b><br>
Total Node: ${result.totalNode}<br>
Total Edge: ${countEdges()}<br>
Node Dikunjungi: ${result.visitedCount}<br>
Titik Rute: ${route.length}`;

            }, 100);

        });

        /* ================= RESET ================= */

        function resetMap() {
            routeLayer && map.removeLayer(routeLayer);
            userMarker && map.removeLayer(userMarker);
            statusBox.innerHTML = "Klik tombol pilih lokasi.";
        }

        function kembaliDashboard() {
            window.location.href = "/";
        }
    </script>

</body>

</html>