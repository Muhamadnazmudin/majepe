<div class="container-fluid">

<h1>Edit Jenis Tugas</h1>

<form method="post">

    <input type="text" name="nama_jenis" value="<?= $jenis->nama_jenis ?>" class="form-control mb-3">

    <button class="btn btn-primary">Update</button>
    <a href="<?= base_url('admin/jenis_tugas') ?>" class="btn btn-secondary">Kembali</a>

</form>

</div>