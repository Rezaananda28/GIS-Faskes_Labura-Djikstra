<?= $this->extend('layout/admin_layout'); ?>
<?= $this->section('content'); ?>

<h2 style="margin-bottom:15px;">Data Fasilitas Kesehatan</h2>

<!-- HEADER -->
<div class="header-area">
    <input type="text" id="searchInput" placeholder="Cari faskes...">
    <button class="btn-add" onclick="openModal()">+ Tambah Faskes</button>
</div>

<!-- TABLE -->
<div class="card">
    <table id="faskesTable">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Jenis</th>
                <th>BPJS</th>
                <th>Alamat</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            <?php $no = 1 + (10 * ($pager->getCurrentPage() - 1)); ?>
            <?php foreach ($faskes as $f): ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= esc($f['nama']); ?></td>
                    <td><?= esc($f['jenis']); ?></td>
                    <td><?= $f['bpjs'] ? 'Ya' : 'Tidak'; ?></td>
                    <td><?= esc($f['alamat']); ?></td>
                    <td>
                        <a href="/faskes/edit/<?= $f['id']; ?>"><button class="btn-edit">Edit</button></a>
                        <a href="/faskes/delete/<?= $f['id']; ?>" onclick="return confirm('Yakin hapus data?')">
                            <button class="btn-delete">Hapus</button>
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="pagination-wrapper">
        <?= $pager->links() ?>
    </div>
</div>

<!-- ================= MODAL TAMBAH ================= -->
<div id="modalTambah" class="modal">
    <div class="modal-content">
        <h3>Tambah Faskes</h3>
        <?= view('faskes/tambah_data', ['faskes' => $faskes]); ?>
    </div>
</div>

<!-- ================= STYLE ================= -->
<style>
    .header-area { display:flex; justify-content:space-between; align-items:center; margin-bottom:15px; }
    #searchInput { padding:8px; border-radius:6px; border:1px solid #ccc; width:250px; }
    .card { background:white; padding:20px; border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,0.08); }
    table { width:100%; border-collapse:collapse; }
    th, td { padding:12px; border-bottom:1px solid #eee; text-align:left; }
    th { background:#f8f9fa; }
    tr:hover { background:#fafafa; }
    .btn-add { background:#0d6efd; color:white; border:none; padding:8px 14px; border-radius:6px; cursor:pointer; }
    .btn-edit { background:#ffc107; border:none; padding:6px 10px; border-radius:6px; cursor:pointer; }
    .btn-delete { background:#dc3545; color:white; border:none; padding:6px 10px; border-radius:6px; cursor:pointer; }
    .modal { display:none; position:fixed; z-index:999; left:0; top:0; width:100%; height:100%; background: rgba(0,0,0,0.5); }
    .modal-content { background:white; width:420px; margin:6% auto; padding:25px; border-radius:12px; animation:fadeIn .3s ease; }
    .modal-content input, .modal-content select, .modal-content textarea { width:100%; padding:10px; margin-top:10px; border-radius:6px; border:1px solid #ccc; }
    .modal-action { margin-top:15px; display:flex; justify-content:flex-end; gap:10px; }
    .btn-cancel { background:#6c757d; color:white; border:none; padding:8px 12px; border-radius:6px; }
    @keyframes fadeIn { from {opacity:0; transform:scale(.9);} to {opacity:1; transform:scale(1);} }
    .pagination-wrapper { margin-top:15px; display:flex; justify-content:flex-end; }
    .pagination li a, .pagination li span { padding:6px 12px; background:#f1f1f1; border-radius:6px; text-decoration:none; }
    .pagination .active span { background:#0d6efd; color:white; }
</style>

<!-- ================= SCRIPT ================= -->
<script>
    function openModal() { document.getElementById('modalTambah').style.display='block'; }
    function closeModal() { document.getElementById('modalTambah').style.display='none'; }
    window.onclick = function(e) {
        let modal = document.getElementById('modalTambah');
        if(e.target==modal){ modal.style.display="none"; }
    }

    document.getElementById("searchInput").addEventListener("keyup", function() {
        let filter = this.value.toLowerCase();
        let rows = document.querySelectorAll("#faskesTable tbody tr");
        rows.forEach(row => {
            let text = row.innerText.toLowerCase();
            row.style.display = text.includes(filter) ? "" : "none";
        });
    });
</script>

<?= $this->endSection(); ?>