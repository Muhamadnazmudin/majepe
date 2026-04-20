<div class="container-fluid">

<h1>Data Kelas</h1>

<a href="<?= base_url('admin/tambah_kelas') ?>" class="btn btn-primary mb-3">+ Tambah</a>

<table class="table table-bordered">
<tr>
    <th>Nama</th>
    <th>Aksi</th>
</tr>

<?php foreach($kelas as $k): ?>
<tr>
    <td><?= $k->nama_kelas ?></td>
    <td>
        <a href="<?= base_url('admin/detail_kelas/'.$k->id) ?>" class="btn btn-info btn-sm">Detail</a>
        <a href="<?= base_url('admin/edit_kelas/'.$k->id) ?>" class="btn btn-warning btn-sm">Edit</a>
        <a href="<?= base_url('admin/hapus_kelas/'.$k->id) ?>" class="btn btn-danger btn-sm">Hapus</a>
    </td>
</tr>
<?php endforeach; ?>

</table>

</div>