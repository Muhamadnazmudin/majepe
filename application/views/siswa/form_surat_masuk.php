<div class="container-fluid">

<h3 class="mb-4">Form Surat Masuk</h3>

<div class="card shadow">
<div class="card-body">

<form method="post" action="<?= base_url('siswa/submit_surat_masuk') ?>" enctype="multipart/form-data">

<input type="hidden" name="tugas_id" value="<?= $tugas->id ?>">

<div class="row">

<!-- KOLOM KIRI -->
<div class="col-md-6">

<div class="form-group">
    <label>Nomor Agenda</label>
    <input type="text" name="nomor_agenda" class="form-control" required>
</div>

<div class="form-group">
    <label>Asal Surat</label>
    <input type="text" name="asal_surat" class="form-control" required>
</div>

<div class="form-group">
    <label>Nomor Surat</label>
    <input type="text" name="nomor_surat" class="form-control" required>
</div>

<div class="form-group">
    <label>Isi Ringkasan</label>
    <textarea name="isi_ringkasan" class="form-control" rows="5" required></textarea>
</div>

</div>

<!-- KOLOM KANAN -->
<div class="col-md-6">

<div class="form-group">
    <label>Kode Klasifikasi</label>
    <select name="kode_klasifikasi" class="form-control" required>
        <option value="">-- Pilih Kode --</option>
        <?php foreach($klasifikasi as $k): ?>
            <option value="<?= $k->kode ?>">
                <?= $k->kode ?> - <?= $k->nama ?>
            </option>
        <?php endforeach; ?>
    </select>
</div>

<div class="form-group">
    <label>Indeks Berkas</label>
    <input type="text" name="indeks_berkas" class="form-control">
</div>

<div class="form-group">
    <label>Tanggal Surat</label>
    <input type="date" name="tanggal_surat" class="form-control" required>
</div>

<div class="form-group">
    <label>Tanggal Diterima</label>
    <input type="date" name="tanggal_diterima" class="form-control" required>
</div>

<div class="form-group">
    <label>Keterangan</label>
    <input type="text" name="keterangan" class="form-control">
</div>

<div class="form-group">
    <label>Upload File (Opsional)</label>
    <input type="file" name="file" class="form-control">
</div>

</div>

</div>

<hr>

<button class="btn btn-success">
    <i class="fas fa-paper-plane"></i> Kirim Tugas
</button>

<a href="<?= base_url('siswa/tugas') ?>" class="btn btn-secondary">
    Kembali
</a>

</form>

</div>
</div>

</div>