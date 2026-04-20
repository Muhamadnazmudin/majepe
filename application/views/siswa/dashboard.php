<div class="container-fluid">

<h1 class="h3 mb-4 text-gray-800">Dashboard Siswa</h1>

<p>Halo, <b><?= $this->session->userdata('nama') ?></b></p>

<div class="row">

    <div class="col-md-3 mb-4">
        <div class="card border-left-primary shadow">
            <div class="card-body">
                <h6>Total Tugas</h6>
                <h3><?= $total ?></h3>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card border-left-secondary shadow">
            <div class="card-body">
                <h6>Belum Dikerjakan</h6>
                <h3><?= $belum ?></h3>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card border-left-warning shadow">
            <div class="card-body">
                <h6>Menunggu Penilaian</h6>
                <h3><?= $menunggu ?></h3>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card border-left-danger shadow">
            <div class="card-body">
                <h6>Perlu Revisi</h6>
                <h3><?= $revisi ?></h3>
            </div>
        </div>
    </div>

</div>

<div class="row">

    <div class="col-md-3 mb-4">
        <div class="card border-left-success shadow">
            <div class="card-body">
                <h6>Selesai</h6>
                <h3><?= $selesai ?></h3>
            </div>
        </div>
    </div>

</div>

<hr>

<h4>Tugas Terbaru</h4>

<table class="table table-bordered">
<tr>
    <th>Judul</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>

<?php foreach($tugas_terbaru as $t): ?>
<tr>
    <td><?= $t->judul ?></td>

    <td>
        <?php if(!$t->status): ?>
            <span class="badge badge-secondary">Belum</span>
        <?php elseif($t->status == 'dikirim'): ?>
            <span class="badge badge-warning">Menunggu</span>
        <?php elseif($t->status == 'direvisi'): ?>
            <span class="badge badge-danger">Revisi</span>
        <?php elseif($t->status == 'disetujui'): ?>
            <span class="badge badge-success">Selesai</span>
        <?php endif; ?>
    </td>

    <td>
        <a href="<?= base_url('siswa/tugas') ?>" class="btn btn-sm btn-primary">
            Lihat
        </a>
    </td>

</tr>
<?php endforeach; ?>

</table>

</div>