<div class="container-fluid">

<h1 class="h3 mb-4">Buat Tugas</h1>

<div class="card shadow">
<div class="card-body">

<form method="post">

<div class="form-group">
    <label>Judul Tugas</label>
    <input type="text" name="judul" class="form-control" required>
</div>

<div class="form-group">
    <label>Jenis Tugas</label>
    <select name="jenis_id" class="form-control" required>
        <?php foreach($jenis as $j): ?>
            <option value="<?= $j->id ?>">
                <?= $j->nama_jenis ?>
            </option>
        <?php endforeach; ?>
    </select>
</div>

<div class="form-group">
    <label>Deskripsi / Instruksi</label>
    <textarea name="deskripsi" class="form-control" rows="4" required></textarea>
</div>

<div class="form-group">
    <label>Pilih Kelas</label>
    <select name="kelas_id[]" class="form-control" multiple required>
        <?php foreach($kelas as $k): ?>
            <option value="<?= $k->id ?>">
                <?= $k->nama_kelas ?>
            </option>
        <?php endforeach; ?>
    </select>
    <small>Pilih lebih dari satu dengan Ctrl / Shift</small>
</div>

<div class="form-group">
    <label>Deadline</label>
    <input type="date" name="deadline" class="form-control" required>
</div>

<button class="btn btn-success">Simpan Tugas</button>

</form>

</div>
</div>

</div>