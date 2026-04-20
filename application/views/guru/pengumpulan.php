<div class="container-fluid">

<h1>Penilaian Tugas Siswa</h1>

<!-- FILTER -->
<form method="get" class="mb-3">
<div class="row">

    <div class="col-md-3">
        <select name="kelas" class="form-control">
            <option value="">-- Semua Kelas --</option>
            <?php foreach($kelas_list as $k): ?>
                <option value="<?= $k->id ?>"><?= $k->nama_kelas ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="col-md-3">
        <input type="text" name="siswa" class="form-control" placeholder="Cari nama siswa">
    </div>

    <div class="col-md-3">
        <select name="status" class="form-control">
            <option value="">-- Semua Status --</option>
            <option value="dikirim">Menunggu</option>
            <option value="direvisi">Revisi</option>
            <option value="disetujui">Disetujui</option>
            <option value="ditolak">Ditolak</option>
        </select>
    </div>

    <div class="col-md-3">
        <button class="btn btn-primary">Filter</button>
        <a href="<?= base_url('guru/pengumpulan') ?>" class="btn btn-secondary">Reset</a>
    </div>

</div>
</form>

<!-- TABEL -->
<div class="table-responsive">
<table class="table table-bordered table-striped">

<thead class="thead-dark">
<tr>
    <th>No</th>
    <th>Nama Siswa</th>
    <th>Kelas</th>
    <th>Tugas</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>
</thead>

<tbody>

<?php $no=1; foreach($data as $d): ?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $d->siswa ?></td>
    <td><?= $d->nama_kelas ?></td>
    <td><?= $d->judul ?></td>

    <td>
        <?php if($d->status == 'dikirim'): ?>
            <span class="badge badge-warning">Menunggu</span>
        <?php elseif($d->status == 'direvisi'): ?>
            <span class="badge badge-danger">Revisi</span>
        <?php elseif($d->status == 'disetujui'): ?>
            <span class="badge badge-success">Disetujui</span>
        <?php elseif($d->status == 'ditolak'): ?>
            <span class="badge badge-dark">Ditolak</span>
        <?php endif; ?>
    </td>

    <td>
        <a href="<?= base_url('guru/detail_pengumpulan/'.$d->id) ?>" class="btn btn-info btn-sm">
            Detail
        </a>
    </td>
</tr>
<?php endforeach; ?>

</tbody>

</table>
</div>

</div>