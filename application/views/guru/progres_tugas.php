<div class="container-fluid">

<h1>Progres Tugas</h1>

<table class="table table-bordered table-striped">

<thead class="thead-dark">
<tr>
    <th>No</th>
    <th>Judul Tugas</th>
    <th>Kelas</th>
    <th>Aksi</th>
</tr>
</thead>

<tbody>

<?php $no=1; foreach($data as $d): ?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $d->judul ?></td>
    <td>
        <span class="badge badge-info">
            <?= $d->nama_kelas ?>
        </span>
    </td>
    <td>
        <a href="<?= base_url('guru/detail_progres/'.$d->id.'/'.$d->kelas_id) ?>" 
           class="btn btn-primary btn-sm">
            Lihat Progres
        </a>
    </td>
</tr>
<?php endforeach; ?>

</tbody>

</table>

</div>