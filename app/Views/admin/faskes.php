<?= $this->extend('layout/admin_layout'); ?>
<?= $this->section('content'); ?>

<h2>Data Fasilitas Kesehatan</h2>

<!-- ================= HEADER ================= -->
<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px;">

    <input type="text" id="searchInput" placeholder="Cari faskes..."
        style="padding:8px; border-radius:6px; border:1px solid #ccc; width:250px;">

    <button class="btn-add" onclick="openModal()">+ Tambah Faskes</button>
</div>

<!-- ================= TABLE ================= -->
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
                    <td class="row-number"><?= $no++; ?></td>
                    <td><?= esc($f['nama_faskes']); ?></td>
                    <td><?= esc($f['jenis_faskes']); ?></td>
                    <td><?= $f['bpjs'] ? 'Ya' : 'Tidak'; ?></td>
                    <td><?= esc($f['alamat']); ?></td>
                    <td>

                        <!-- EDIT -->
                        <button
                            class="btn-edit"
                            onclick="editData(this)"
                            data-id="<?= $f['id']; ?>"
                            data-nama="<?= esc($f['nama_faskes']); ?>"
                            data-jenis="<?= esc($f['jenis_faskes']); ?>"
                            data-bpjs="<?= $f['bpjs']; ?>"
                            data-alamat="<?= esc($f['alamat']); ?>"
                            data-lat="<?= $f['latitude']; ?>"
                            data-lng="<?= $f['longitude']; ?>">
                            Edit
                        </button>

                        <!-- DELETE -->
                        <a href="/faskes/delete/<?= $f['id']; ?>"
                            onclick="return confirm('Yakin hapus data?')">
                            <button class="btn-delete">Hapus</button>
                        </a>

                    </td>
                </tr>
            <?php endforeach; ?>

        </tbody>
    </table>
</div>

<!-- PAGINATION CODEIGNITER -->
<div class="pagination-wrapper">
    <?= $pager->links() ?>
</div>



<!-- ================= MODAL ================= -->
<div id="modalTambah" class="modal">
    <div class="modal-content">

        <h3 id="modalTitle">Tambah Faskes</h3>

        <form id="formFaskes" action="/faskes/simpan" method="post">

            <input type="hidden" name="id" id="edit_id">

            <input type="text" id="nama" name="nama" placeholder="Nama Faskes" required>

            <select id="jenis" name="jenis" required>
                <option value="">-- Pilih Jenis --</option>
                <option>Rumah Sakit</option>
                <option>Puskesmas</option>
                <option>Klinik</option>
            </select>

            <label>BPJS:</label>
            <select id="bpjs" name="bpjs">
                <option value="1">Ya</option>
                <option value="0">Tidak</option>
            </select>

            <textarea id="alamat" name="alamat" placeholder="Alamat"></textarea>

            <input type="text" id="lat" name="lat" placeholder="Latitude">
            <input type="text" id="lng" name="lng" placeholder="Longitude">

            <div class="modal-action">
                <button type="button" class="btn-cancel" onclick="closeModal()">Batal</button>
                <button class="btn-add">Simpan</button>
            </div>

        </form>
    </div>
</div>


<!-- ================= STYLE ================= -->
<style>
    .modal {
        display: none;
        position: fixed;
        z-index: 999;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, .5);
    }

    .modal-content {
        background: white;
        width: 400px;
        margin: 8% auto;
        padding: 25px;
        border-radius: 12px;
    }

    .modal-content input,
    .modal-content select,
    .modal-content textarea {
        width: 100%;
        padding: 10px;
        margin-top: 10px;
        border-radius: 6px;
        border: 1px solid #ccc;
    }

    .modal-action {
        margin-top: 15px;
        display: flex;
        justify-content: flex-end;
        gap: 10px;
    }

    /* ================= MODERN PAGINATION ================= */

    .pagination-wrapper nav {
        display: flex;
    }

    .pagination-wrapper ul {
        display: flex;
        list-style: none;
        gap: 8px;
        padding: 0;
        margin: 0;
    }

    .pagination-wrapper li {
        display: inline-block;
    }

    .pagination-wrapper a,
    .pagination-wrapper span {
        display: block;
        padding: 8px 14px;
        border-radius: 10px;
        border: 1px solid #e5e7eb;
        text-decoration: none;
        font-size: 14px;
        color: #374151;
        background: white;
        transition: all .25s ease;
    }

    /* hover */
    .pagination-wrapper a:hover {
        background: #0d6efd;
        color: white;
        border-color: #0d6efd;
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(13, 110, 253, .25);
    }

    /* active page */
    .pagination-wrapper .active span {
        background: #0d6efd;
        color: white;
        font-weight: 600;
        border-color: #0d6efd;
    }

    /* disabled */
    .pagination-wrapper .disabled span {
        opacity: .4;
    }

    .pagination-wrapper nav {
        width: 100%;
        display: flex;
        justify-content: flex-end;
    }
</style>


<!-- ================= SCRIPT ================= -->
<script>
    const modal = document.getElementById('modalTambah');
    const form = document.getElementById('formFaskes');

    /* ================= TAMBAH ================= */
    function openModal() {

        form.reset();

        document.getElementById('edit_id').value = '';
        form.action = "/faskes/simpan";

        document.getElementById('modalTitle').innerText = "Tambah Faskes";

        modal.style.display = 'block';
    }

    /* ================= EDIT ================= */
    function editData(btn) {

        document.getElementById('edit_id').value = btn.dataset.id;
        document.getElementById('nama').value = btn.dataset.nama;
        document.getElementById('jenis').value = btn.dataset.jenis;
        document.getElementById('bpjs').value = btn.dataset.bpjs;
        document.getElementById('alamat').value = btn.dataset.alamat;
        document.getElementById('lat').value = btn.dataset.lat;
        document.getElementById('lng').value = btn.dataset.lng;

        form.action = "/faskes/update/" + btn.dataset.id;

        document.getElementById('modalTitle').innerText = "Edit Faskes";

        modal.style.display = 'block';
    }

    /* ================= CLOSE ================= */
    function closeModal() {
        modal.style.display = 'none';
    }

    window.onclick = function(event) {
        if (event.target == modal) {
            modal.style.display = "none";
        }
    }

    /* ================= SEARCH ================= */
    document.getElementById("searchInput")
        .addEventListener("keyup", function() {

            let filter = this.value.toLowerCase();
            let rows = document.querySelectorAll("#faskesTable tbody tr");

            rows.forEach(row => {
                let text = row.innerText.toLowerCase();
                row.style.display = text.includes(filter) ? "" : "none";
            });

        });
</script>

<?= $this->endSection(); ?>