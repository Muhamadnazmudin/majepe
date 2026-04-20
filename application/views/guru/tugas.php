<div class="container-fluid">

<h1>Data Tugas</h1>

<a href="<?= base_url('guru/tambah_tugas') ?>" class="btn btn-primary mb-3">
    + Buat Tugas
</a>

<div class="table-responsive">
<table class="table table-bordered table-striped">

<thead class="thead-dark">
<tr>
    <th>No</th>
    <th>Judul</th>
    <th>Jenis</th>
    <th>Kelas Tujuan</th>
    <th>Deskripsi</th>
    <th>Deadline</th>
</tr>
</thead>

<tbody>

<?php $no=1; foreach($tugas as $t): ?>
<tr>

    <td><?= $no++ ?></td>

    <td>
        <b><?= $t->judul ?></b>
    </td>

    <td>
        <span class="badge badge-info">
            <?= $t->nama_jenis ?? '-' ?>
        </span>
    </td>

    <td>
        <span class="badge badge-secondary">
            <?= $t->kelas ?? '-' ?>
        </span>
    </td>

    <td style="max-width:200px;">
        <?= substr($t->deskripsi,0,50) ?>...
    </td>

    <td>
        <?= $t->deadline ?>
    </td>

</tr>
<?php endforeach; ?>

</tbody>

</table>
</div>

</div>