<div class="container-fluid">

<h2>Progres Tugas</h2>

<p>
    <b>Tugas:</b> <?= $info->judul ?> <br>
    <b>Kelas:</b> <?= $info->nama_kelas ?>
</p>

<table class="table table-bordered">

<tr>
    <th>No</th>
    <th>Nama Siswa</th>
    <th>Status</th>
</tr>

<?php $no=1; foreach($siswa as $s): ?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $s->nama ?></td>

    <td>
        <?php if($s->status == 'belum'): ?>
            <span class="badge badge-secondary">Belum</span>

        <?php elseif($s->status == 'dikirim'): ?>
            <span class="badge badge-warning">Menunggu</span>

        <?php elseif($s->status == 'direvisi'): ?>
            <span class="badge badge-danger">Revisi</span>

        <?php elseif($s->status == 'disetujui'): ?>
            <span class="badge badge-success">Selesai</span>

        <?php elseif($s->status == 'ditolak'): ?>
            <span class="badge badge-dark">Ditolak</span>
        <?php endif; ?>
    </td>

</tr>
<?php endforeach; ?>

</table>

</div>