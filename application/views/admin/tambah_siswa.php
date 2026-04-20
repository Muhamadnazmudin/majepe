<div class="container-fluid">

<h1>Tambah Siswa</h1>

<form method="post">

<input type="text" name="nama" class="form-control mb-2" placeholder="Nama Siswa" required>

<input type="text" name="nisn" class="form-control mb-2" placeholder="NISN" required>

<select name="kelas" class="form-control mb-3" required>
    <option value="">-- Pilih Kelas --</option>
    <?php foreach($kelas as $k): ?>
        <option value="<?= $k->id ?>">
            <?= $k->nama_kelas ?>
        </option>
    <?php endforeach; ?>
</select>

<button class="btn btn-success">Simpan</button>

</form>

</div>