<!DOCTYPE html>
<html>

<head>
    <title><?= $title ?? 'User' ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        * {
            box-sizing: border-box;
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
            font-size: 18px;
            font-weight: bold;
        }

        .topbar .login-btn {
            background: #1ab394;
            padding: 8px 14px;
            border-radius: 6px;
            text-decoration: none;
            color: white;
        }

        /* ================= SIDEBAR ================= */
        .sidebar {
            position: fixed;
            top: 60px;
            left: 0;
            width: 220px;
            height: calc(100vh - 60px);
            background: #2f4050;
            color: white;
            padding: 20px;
        }

        .sidebar h3 {
            margin-top: 0;
            text-align: center;
        }

        .sidebar a {
            display: block;
            color: white;
            padding: 10px;
            margin: 10px 0;
            text-decoration: none;
            border-radius: 5px;
        }

        .sidebar a:hover {
            background: #1ab394;
        }

        /* ================= MAIN ================= */
        .main {
            margin-left: 220px;
            margin-top: 40px;
            height: calc(100vh - 60px);
            overflow-y: auto;
            padding: 20px;
        }

        /* ================= CARD ================= */
        .card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>

    <!-- TOPBAR -->
    <div class="topbar">
        <div class="title">LABURACARE</div>
        <a href="/login" class="login-btn">Login</a>
    </div>

    <!-- SIDEBAR -->
    <div class="sidebar">
        <a href="/">Dashboard</a>
        <a href="/peta-wilayah">Peta Wilayah</a>
        <a href="/faskes-terdekat">Cari Faskes Terdekat</a>
    </div>

    <!-- MAIN -->
    <div class="main">
        <?= $this->renderSection('content'); ?>
    </div>

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

</body>

</html>