<?= $this->extend('layout/admin_layout'); ?>
<?= $this->section('content'); ?>

<h2>Manajemen Admin</h2>

<!-- HEADER TABLE + BUTTON -->
<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px;">
    <h3>Data Admin</h3>

    <button class="btn-add" onclick="openModal()">+ Tambah Admin</button>
</div>

<!-- TABLE -->
<div class="card">
    <table>
        <tr>
            <th>No</th>
            <th>Username</th>
            <th>Aksi</th>
        </tr>

        <?php $no = 1;
        foreach ($admins as $a): ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $a['username']; ?></td>
                <td>
                    <button class="btn-edit"
                        onclick="openEditModal('<?= $a['id']; ?>','<?= $a['username']; ?>')">
                        Edit
                    </button>

                    <a href="/admin/delete/<?= $a['id']; ?>" onclick="return confirm('Yakin?')">
                        <button class="btn-delete">Hapus</button>
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>

    </table>
</div>


<!-- MODAL EDIT -->
<div id="modalEdit" class="modal">
    <div class="modal-content">

        <h3>Edit Admin</h3>

        <form action="/admin/update" method="post">
            <input type="hidden" name="id" id="edit_id">

            <input type="text" name="username" id="edit_username" required><br><br>
            <input type="password" name="password" placeholder="Password Baru (opsional)"><br><br>

            <div style="margin-top:15px;">
                <button type="button" class="btn-cancel" onclick="closeEditModal()">Batal</button>
                <button class="btn-edit">Update</button>
            </div>
        </form>

    </div>
</div>

<!-- MODAL TAMBAH ADMIN -->
<div id="modalTambah" class="modal">
    <div class="modal-content">

        <h3>Tambah Admin</h3>

        <form action="/admin/simpan" method="post">
            <input type="text" name="username" placeholder="Username" required><br><br>
            <input type="password" name="password" placeholder="Password" required><br><br>

            <div style="margin-top:15px;">
                <button type="button" class="btn-cancel" onclick="closeModal()">Batal</button>
                <button class="btn-add">Simpan</button>
            </div>
        </form>

    </div>
</div>

<!-- STYLE MODAL -->
<style>
    .modal {
        display: none;
        position: fixed;
        z-index: 999;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
    }

    .modal-content {
        background: white;
        width: 350px;
        margin: 10% auto;
        padding: 20px;
        border-radius: 12px;
        animation: fadeIn 0.3s ease;
    }

    .modal-content input {
        width: 100%;
        padding: 10px;
        border-radius: 5px;
        border: 1px solid #ccc;
    }

    .btn-cancel {
        background: gray;
        color: white;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: scale(0.9);
        }

        to {
            opacity: 1;
            transform: scale(1);
        }
    }
</style>

<!-- SCRIPT -->
<script>
    function openModal() {
        document.getElementById('modalTambah').style.display = 'block';
    }

    function closeModal() {
        document.getElementById('modalTambah').style.display = 'none';
    }

    function openEditModal(id, username) {
        document.getElementById('modalEdit').style.display = 'block';

        document.getElementById('edit_id').value = id;
        document.getElementById('edit_username').value = username;
    }

    function closeEditModal() {
        document.getElementById('modalEdit').style.display = 'none';
    }
</script>

<?= $this->endSection(); ?>