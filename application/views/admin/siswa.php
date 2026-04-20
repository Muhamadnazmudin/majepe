<div class="container-fluid">

<h1>Data Siswa</h1>

<a href="<?= base_url('admin/tambah_siswa') ?>" class="btn btn-primary mb-3">
    + Tambah Siswa
</a>

<table class="table table-bordered">

<tr>
    <th>No</th>
    <th>Nama</th>
    <th>NISN</th>
    <th>Kelas</th>
</tr>

<?php $no=1; foreach($siswa as $s): ?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $s->nama ?></td>
    <td><?= $s->username ?></td>
    <td><?= $s->nama_kelas ?></td>
</tr>
<?php endforeach; ?>

</table>

</div>