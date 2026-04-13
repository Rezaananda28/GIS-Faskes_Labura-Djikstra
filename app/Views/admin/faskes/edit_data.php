<h3>Edit Faskes</h3>

<form action="/faskes/update/<?= $faskes['id']; ?>" method="post">

    <input type="text" name="nama" placeholder="Nama Faskes" value="<?= esc($faskes['nama']); ?>" required>

    <select name="jenis" required>
        <option value="">-- Pilih Jenis --</option>
        <option <?= $faskes['jenis'] == 'Rumah Sakit' ? 'selected' : '' ?>>Rumah Sakit</option>
        <option <?= $faskes['jenis'] == 'Puskesmas' ? 'selected' : '' ?>>Puskesmas</option>
        <option <?= $faskes['jenis'] == 'Klinik' ? 'selected' : '' ?>>Klinik</option>
    </select>

    <label>BPJS</label>
    <select name="bpjs">
        <option value="1" <?= $faskes['bpjs'] ? 'selected' : '' ?>>Ya</option>
        <option value="0" <?= !$faskes['bpjs'] ? 'selected' : '' ?>>Tidak</option>
    </select>

    <textarea name="alamat" placeholder="Alamat"><?= esc($faskes['alamat']); ?></textarea>

    <!-- MAP PICKER MENAMPILKAN LOKASI LAMA -->
    <?= view('faskes/map_picker', ['faskes' => $faskes]); ?>

    <div class="modal-action">
        <a href="/faskes" class="btn-cancel">Batal</a>
        <button type="submit" class="btn-add">Update</button>
    </div>

</form>