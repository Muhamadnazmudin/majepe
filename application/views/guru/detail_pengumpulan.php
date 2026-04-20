<div class="container-fluid">

<h2>Detail Tugas</h2>

<div class="card shadow">
<div class="card-body">

<p><b>Nama Siswa:</b> <?= $data->siswa ?></p>
<p><b>Tugas:</b> <?= $data->judul ?></p>

<hr>

<h5>Data Tugas</h5>

<?php if($data->jenis_id == 1): // SURAT MASUK ?>

    <table class="table table-bordered">
        <tr><th>Nomor Agenda</th><td><?= $json['nomor_agenda'] ?? '-' ?></td></tr>
        <tr><th>Kode Klasifikasi</th><td><?= $json['kode_klasifikasi'] ?? '-' ?></td></tr>
        <tr><th>Indeks Berkas</th><td><?= $json['indeks_berkas'] ?? '-' ?></td></tr>
        <tr><th>Asal Surat</th><td><?= $json['asal_surat'] ?? '-' ?></td></tr>
        <tr><th>Nomor Surat</th><td><?= $json['nomor_surat'] ?? '-' ?></td></tr>
        <tr><th>Tanggal Surat</th><td><?= $json['tanggal_surat'] ?? '-' ?></td></tr>
        <tr><th>Tanggal Diterima</th><td><?= $json['tanggal_diterima'] ?? '-' ?></td></tr>
        <tr><th>Isi Ringkasan</th><td><?= $json['isi_ringkasan'] ?? '-' ?></td></tr>
        <tr><th>Keterangan</th><td><?= $json['keterangan'] ?? '-' ?></td></tr>
    </table>

<?php elseif($data->jenis_id == 2): // SURAT KELUAR ?>

    <table class="table table-bordered">
        <tr><th>Nomor Surat</th><td><?= $json['nomor_surat'] ?? '-' ?></td></tr>
        <tr><th>Tujuan Surat</th><td><?= $json['tujuan_surat'] ?? '-' ?></td></tr>
        <tr><th>Perihal</th><td><?= $json['perihal'] ?? '-' ?></td></tr>
        <tr><th>Kode Klasifikasi</th><td><?= $json['kode_klasifikasi'] ?? '-' ?></td></tr>
        <tr><th>Tanggal Surat</th><td><?= $json['tanggal_surat'] ?? '-' ?></td></tr>
        <tr><th>Isi Surat</th><td><?= $json['isi_surat'] ?? '-' ?></td></tr>
        <tr><th>Keterangan</th><td><?= $json['keterangan'] ?? '-' ?></td></tr>
    </table>

<?php else: ?>

    <p><?= $data->isi ?? '-' ?></p>

<?php endif; ?>

<hr>

<h5>File Lampiran</h5>

<?php if($data->file_path): ?>
    <a href="<?= base_url('uploads/'.$data->file_path) ?>" target="_blank" class="btn btn-info btn-sm">
        Lihat File
    </a>
<?php else: ?>
    <p>Tidak ada file</p>
<?php endif; ?>

<hr>

<h5>Penilaian</h5>

<form method="post" action="<?= base_url('guru/proses_nilai/'.$data->id) ?>">

<input type="number" name="nilai" value="<?= $data->nilai ?? '' ?>" class="form-control mb-2" placeholder="Nilai">

<textarea name="catatan" class="form-control mb-2" placeholder="Catatan guru"><?= $data->catatan ?? '' ?></textarea>

<select name="status" class="form-control mb-3">
    <option value="disetujui" <?= ($data->status=='disetujui')?'selected':'' ?>>Setujui</option>
    <option value="direvisi" <?= ($data->status=='direvisi')?'selected':'' ?>>Revisi</option>
    <option value="ditolak" <?= ($data->status=='ditolak')?'selected':'' ?>>Tolak</option>
</select>

<button class="btn btn-success">Simpan Penilaian</button>

</form>

</div>
</div>

</div>