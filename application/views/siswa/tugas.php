<div class="container-fluid">

<h1>Tugas Saya</h1>

<div class="table-responsive">
<table class="table table-bordered table-striped">

<thead class="thead-dark">
<tr>
    <th>No</th>
    <th>Judul</th>
    <th>Guru</th>
    <th>Deskripsi</th>
    <th>Deadline</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>
</thead>

<tbody>

<?php $no=1; foreach($tugas as $t): ?>
<tr>
    <td><?= $no++ ?></td>

    <td><?= $t->judul ?></td>

    <td>
        <span class="badge badge-info">
            <?= $t->guru ?>
        </span>
    </td>

    <td style="max-width:200px;">
        <?= substr($t->deskripsi,0,50) ?>...
    </td>

    <td><?= $t->deadline ?></td>

    <td>
        <?php if(!$t->status): ?>
            <span class="badge badge-secondary">Belum Dikerjakan</span>

        <?php elseif($t->status == 'dikirim'): ?>
            <span class="badge badge-warning">Menunggu</span>

        <?php elseif($t->status == 'direvisi'): ?>
            <span class="badge badge-danger">Revisi</span>

        <?php elseif($t->status == 'disetujui'): ?>
            <span class="badge badge-success">Selesai</span>
        <?php endif; ?>
    </td>

    <td>
        <?php if(!$t->status): ?>
            <a href="<?= base_url('siswa/kerjakan/'.$t->id) ?>" class="btn btn-primary btn-sm">
                Kerjakan
            </a>

        <?php elseif($t->status == 'direvisi'): ?>
            <a href="<?= base_url('siswa/edit/'.$t->pengumpulan_id) ?>" class="btn btn-warning btn-sm">
                Revisi
            </a>

        <?php else: ?>
            <a href="<?= base_url('siswa/detail/'.$t->pengumpulan_id) ?>" class="btn btn-info btn-sm">
                Detail
            </a>
        <?php endif; ?>
    </td>

</tr>
<?php endforeach; ?>

</tbody>

</table>
</div>

</div>