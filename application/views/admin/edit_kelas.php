<div class="container-fluid">

<h1 class="h3 mb-4 text-gray-800">Edit Kelas</h1>

<div class="card shadow">
<div class="card-body">

<form method="post">

<div class="form-group">
    <label>Nama Kelas</label>
    <input type="text" name="nama_kelas" 
        value="<?= $kelas->nama_kelas ?>" 
        class="form-control" required>
</div>

<button class="btn btn-primary">Update</button>
<a href="<?= base_url('admin/kelas') ?>" class="btn btn-secondary">Kembali</a>

</form>

</div>
</div>

</div>