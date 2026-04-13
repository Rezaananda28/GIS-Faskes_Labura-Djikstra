<?= $this->extend('layout/admin_layout'); ?>
<?= $this->section('content'); ?>

<h2>Dashboard</h2>
<p>Selamat datang, <b><?= session('username'); ?></b></p>

<style>
    /* ================= CARDS ATAS ================= */
    .cards {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
        margin-top: 20px;
    }

    .card-box {
        flex: 1;
        padding: 20px;
        border-radius: 12px;
        color: white;
        position: relative;
        overflow: hidden;
    }

    .card-box h3 {
        margin: 0;
        font-size: 16px;
    }

    .card-box h1 {
        margin-top: 10px;
        font-size: 32px;
    }

    /* warna beda tiap card */
    .bg-total {
        background: linear-gradient(135deg, #36d1dc, #5b86e5);
    }

    .bg-rs {
        background: linear-gradient(135deg, #ff7e5f, #feb47b);
    }

    .bg-puskesmas {
        background: linear-gradient(135deg, #11998e, #38ef7d);
    }

    .bg-klinik {
        background: linear-gradient(135deg, #fc466b, #3f5efb);
    }

    .card-box::after {
        content: "";
        position: absolute;
        right: -20px;
        bottom: -20px;
        width: 100px;
        height: 100px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
    }

    /* ================= MAP LAYOUT ================= */
    .map-wrapper {
        display: grid;
        grid-template-columns: 3fr 1.2fr;
        gap: 25px;
        align-items: stretch;
    }

    /* MAP AREA */
    .map-area {
        background: white;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 6px 18px rgba(0, 0, 0, .08);
    }

    /* paksa tinggi map modern */
    .map-area #map {
        height: 520px !important;
        width: 100%;
    }

    /* ================= SIDEBAR ================= */
    .map-sidebar {
        display: flex;
        flex-direction: column;
        gap: 18px;
    }

    /* CARD KANAN */
    .info-card {
        background: white;
        padding: 12px;
        border-radius: 14px;
        box-shadow: 0 6px 18px rgba(0, 0, 0, .08);
    }

    /* ================= LEGEND ICON (SAMA KAYAK MAP) ================= */
    .legend-item {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 12px;
        font-size: 14px;
    }

    /* icon marker mini */
    .marker-icon {
        width: 26px;
        height: 26px;
    }

    /* ================= BPJS ================= */
    .stat-box {
        padding: 6px 4px;
        border-radius: 10px;
        margin-top: 6px;
        display: flex;
        justify-content: space-between;
        font-size: 14px;
        font-weight: 500;
    }

    .stat-box.yes {
        background: #ecfdf5;
        color: #065f46;
    }

    .stat-box.no {
        background: #fef2f2;
        color: #7f1d1d;
    }

    /* ================= RESPONSIVE ================= */
    @media (max-width: 1000px) {

        .cards {
            grid-template-columns: repeat(2, 1fr);
        }

        .map-wrapper {
            grid-template-columns: 1fr;
        }

        .map-area #map {
            height: 450px !important;
        }
    }

    .legend-icon {
        width: 16px;
        height: 26px;
        background-size: contain;
        background-repeat: no-repeat;
        display: inline-block;
    }

    /* icon leaflet asli */
    .icon-rs {
        background-image:
            url('https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon.png');
        filter: hue-rotate(320deg);
    }

    .icon-puskesmas {
        background-image:
            url('https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon.png');
        filter: hue-rotate(120deg);
    }

    .icon-klinik {
        background-image:
            url('https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon.png');
        filter: hue-rotate(40deg);
    }
</style>
<div class="cards">

    <div class="card-box bg-total">
        <h3>Total Faskes</h3>
        <h1><?= $total; ?></h1>
    </div>

    <div class="card-box bg-rs">
        <h3>Rumah Sakit</h3>
        <h1><?= $rs; ?></h1>
    </div>

    <div class="card-box bg-puskesmas">
        <h3>Puskesmas</h3>
        <h1><?= $puskesmas; ?></h1>
    </div>

    <div class="card-box bg-klinik">
        <h3>Klinik</h3>
        <h1><?= $klinik; ?></h1>
    </div>

</div>

<hr style="margin:40px 0;">

<h3>Persebaran Fasilitas Kesehatan</h3>

<div class="map-wrapper">

    <!-- MAP -->
    <div class="map-area">
        <?= view('/map_picker', ['faskes' => $faskes]); ?>
    </div>

    <!-- SIDEBAR -->
    <div class="map-sidebar">

        <div class="info-card">
            <h4>📍 Klasifikasi Faskes</h4>

            <div class="legend-item">
                <img class="legend-icon"
                    src="https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-red.png">
                Rumah Sakit
            </div>

            <div class="legend-item">
                <img class="legend-icon"
                    src="https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-green.png">
                Puskesmas
            </div>

            <div class="legend-item">
                <img class="legend-icon"
                    src="https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-orange.png">
                Klinik
            </div>

        </div>

        <!-- STATISTIK BPJS -->
        <div class="info-card">
            <h4>💳 Statistik BPJS</h4>

            <div class="stat-box yes">
                ✔ Melayani BPJS
                <b><?= $bpjs_yes; ?> Faskes</b>
            </div>

            <div class="stat-box no">
                ✖ Non BPJS
                <b><?= $bpjs_no; ?> Faskes</b>
            </div>
        </div>

        <!-- WILAYAH -->
        <div class="info-card">
            <h4>🌍 Wilayah</h4>
            <p>
                Kabupaten Labuhanbatu Utara<br>
                Sumatera Utara
            </p>
        </div>

    </div>

</div>
<?= $this->endSection(); ?>