<div class="container-fluid">

<h2>Kelas: <?= $kelas->nama_kelas ?></h2>

<h4>Tambah Siswa</h4>
<form method="post" action="<?= base_url('admin/assign_siswa') ?>">
    <input type="hidden" name="kelas_id" value="<?= $kelas->id ?>">

    <select name="siswa_id" class="form-control mb-2">
        <?php foreach($siswa as $s): ?>
            <option value="<?= $s->id ?>"><?= $s->nama ?></option>
        <?php endforeach; ?>
    </select>

    <button class="btn btn-success">Tambah</button>
</form>

<hr>

<h4>Anggota Kelas</h4>

<table class="table table-bordered">
<tr>
    <th>Nama</th>
    <th>Aksi</th>
</tr>

<?php foreach($anggota as $a): ?>
<tr>
    <td><?= $a->nama ?></td>
    <td>
        <a href="<?= base_url('admin/hapus_siswa_kelas/'.$a->id.'/'.$kelas->id) ?>" class="btn btn-danger btn-sm">Hapus</a>
    </td>
</tr>
<?php endforeach; ?>

</table>

</div>