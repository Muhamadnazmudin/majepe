<div class="container-fluid">

<h1 class="h3 mb-4 text-gray-800">Jenis Tugas</h1>

<a href="<?= base_url('admin/tambah_jenis') ?>" class="btn btn-primary mb-3">
    + Tambah Jenis
</a>

<table class="table table-bordered">
<tr>
    <th>Nama Jenis</th>
    <th>Aksi</th>
</tr>

<?php foreach($jenis as $j): ?>
<tr>
    <td><?= $j->nama_jenis ?></td>
    <td>
        <a href="<?= base_url('admin/edit_jenis/'.$j->id) ?>" class="btn btn-warning btn-sm">Edit</a>
        <a href="<?= base_url('admin/hapus_jenis/'.$j->id) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus?')">Hapus</a>
    </td>
</tr>
<?php endforeach; ?>

</table>

</div>