<div class="container-fluid">

<h1>Kode Klasifikasi</h1>

<a href="<?= base_url('guru/tambah_klasifikasi') ?>" class="btn btn-primary mb-3">
    + Tambah
</a>

<table class="table table-bordered">
<tr>
    <th>Kode</th>
    <th>Nama</th>
    <th>Aksi</th>
</tr>

<?php foreach($klasifikasi as $k): ?>
<tr>
    <td><?= $k->kode ?></td>
    <td><?= $k->nama ?></td>
    <td>
        <a href="<?= base_url('guru/edit_klasifikasi/'.$k->id) ?>" class="btn btn-warning btn-sm">Edit</a>
        <a href="<?= base_url('guru/hapus_klasifikasi/'.$k->id) ?>" class="btn btn-danger btn-sm">Hapus</a>
    </td>
</tr>
<?php endforeach; ?>
</table>

</div>