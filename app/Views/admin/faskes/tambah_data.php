<?= $this->extend('layout/admin_layout'); ?>
<?= $this->section('content'); ?>

<h2>Tambah Fasilitas Kesehatan</h2>

<?php if (session()->getFlashdata('errors')): ?>
    <div style="color:red;">
        <ul>
            <?php foreach (session()->getFlashdata('errors') as $error): ?>
                <li><?= esc($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form action="/faskes/simpan" method="post">
    <label>Nama Faskes</label>
    <input type="text" name="nama" value="<?= old('nama') ?>" required>

    <label>Jenis Faskes</label>
    <select name="jenis" required>
        <option value="">-- Pilih Jenis --</option>
        <option value="Rumah Sakit" <?= old('jenis') == 'Rumah Sakit' ? 'selected' : '' ?>>Rumah Sakit</option>
        <option value="Puskesmas" <?= old('jenis') == 'Puskesmas' ? 'selected' : '' ?>>Puskesmas</option>
        <option value="Klinik" <?= old('jenis') == 'Klinik' ? 'selected' : '' ?>>Klinik</option>
    </select>

    <label>BPJS</label>
    <select name="bpjs">
        <option value="1" <?= old('bpjs') == '1' ? 'selected' : '' ?>>Ya</option>
        <option value="0" <?= old('bpjs') == '0' ? 'selected' : '' ?>>Tidak</option>
    </select>

    <label>Alamat</label>
    <textarea name="alamat" required><?= old('alamat') ?></textarea>

    <label>Latitude</label>
    <input type="text" name="lat" value="<?= old('lat') ?>" required>

    <label>Longitude</label>
    <input type="text" name="lng" value="<?= old('lng') ?>" required>

    <button type="submit">Simpan</button>
    <a href="/faskes"><button type="button">Batal</button></a>
</form>

<?= $this->endSection(); ?>