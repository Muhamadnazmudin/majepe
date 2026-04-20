<div class="container-fluid">

<h1 class="h3 mb-4 text-gray-800">
    Dashboard Guru
</h1>

<p>Selamat datang, <b><?= $this->session->userdata('nama') ?></b></p>

<div class="row">

    <!-- Total Tugas -->
    <div class="col-md-3 mb-4">
        <div class="card border-left-primary shadow">
            <div class="card-body">
                <h6>Total Tugas</h6>
                <h3><?= $total_tugas ?></h3>
            </div>
        </div>
    </div>

    <!-- Pengumpulan -->
    <div class="col-md-3 mb-4">
        <div class="card border-left-info shadow">
            <div class="card-body">
                <h6>Total Pengumpulan</h6>
                <h3><?= $total_pengumpulan ?></h3>
            </div>
        </div>
    </div>

    <!-- Menunggu -->
    <div class="col-md-3 mb-4">
        <div class="card border-left-warning shadow">
            <div class="card-body">
                <h6>Menunggu Penilaian</h6>
                <h3><?= $menunggu ?></h3>
            </div>
        </div>
    </div>

    <!-- Revisi -->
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

    <!-- Selesai -->
    <div class="col-md-3 mb-4">
        <div class="card border-left-success shadow">
            <div class="card-body">
                <h6>Disetujui</h6>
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
    <th>Deadline</th>
</tr>

<?php foreach($tugas_terbaru as $t): ?>
<tr>
    <td><?= $t->judul ?></td>
    <td><?= $t->deadline ?></td>
</tr>
<?php endforeach; ?>

</table>

</div>