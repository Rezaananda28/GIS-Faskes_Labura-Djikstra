<!DOCTYPE html>
<html>

<head>
    <title><?= $title ?? 'Admin' ?></title>

    <style>
        /* RESET DASAR */
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial;
            background: #f4f6f9;
            overflow: hidden;
            /* body tidak scroll */
        }

        .container {
            height: 100vh;
        }

        /* ======================
       SIDEBAR (FIXED)
    ====================== */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 220px;
            height: 100vh;
            background: #2f4050;
            color: white;
            padding: 20px;
            overflow: hidden;
            /* sidebar tidak scroll */
        }

        .sidebar h2 {
            text-align: center;
            margin-top: 0;
        }

        .sidebar a {
            display: block;
            color: white;
            padding: 10px;
            margin: 10px 0;
            text-decoration: none;
            border-radius: 5px;
            transition: 0.2s;
        }

        .sidebar a:hover {
            background: #1ab394;
        }

        /* ======================
       MAIN CONTENT
    ====================== */
        .main {
            margin-left: 220px;
            /* sama dengan sidebar */
            height: 100vh;
            overflow-y: auto;
            /* hanya content scroll */
            padding: 20px;
            padding-bottom: 60px;
            /* beri jarak bawah untuk pagination */
        }

        /* ======================
       CARD
    ====================== */
        .card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        /* ======================
       BUTTON
    ====================== */
        button {
            padding: 8px 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .btn-add {
            background: #1ab394;
            color: white;
        }

        .btn-edit {
            background: orange;
            color: white;
        }

        .btn-delete {
            background: red;
            color: white;
        }

        /* ======================
       TABLE
    ====================== */
        table {
            width: 100%;
            border-collapse: collapse;
        }

        table th,
        table td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        /* ======================
       MODAL
    ====================== */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 999;
        }

        .modal-content {
            background: white;
            padding: 20px;
            width: 300px;
            margin: 15% auto;
            border-radius: 10px;
            text-align: center;
        }
    </style>
</head>

<body>

    <div class="container">

        <!-- Sidebar -->
        <div class="sidebar">
            <h2>LABURACARE</h2>

            <a href="/dashboard">Dashboard</a>
            <a href="/admin">Kelola Admin</a>
            <a href="/faskes">Data Faskes</a>
            <a href="#" onclick="openLogoutModal()">Logout</a>
        </div>

        <!-- Main Content -->
        <div class="main">
            <?= $this->renderSection('content'); ?>
        </div>

    </div>

    <!-- Modal Logout -->
    <div id="logoutModal" class="modal">
        <div class="modal-content">
            <h3>Konfirmasi Logout</h3>
            <p>Apakah yakin ingin logout?</p>

            <button onclick="closeLogoutModal()">Batal</button>
            <a href="/logout"><button>Ya, Logout</button></a>
        </div>
    </div>

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>
        function openLogoutModal() {
            document.getElementById('logoutModal').style.display = 'block';
        }

        function closeLogoutModal() {
            document.getElementById('logoutModal').style.display = 'none';
        }
    </script>

</body>

</html>