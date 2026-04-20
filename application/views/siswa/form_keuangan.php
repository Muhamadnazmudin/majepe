<div class="container-fluid">

<h3 class="mb-4">Upload Laporan Keuangan</h3>

<div class="card shadow">
<div class="card-body">

<form method="post" action="<?= base_url('siswa/submit_keuangan') ?>" enctype="multipart/form-data">

<input type="hidden" name="tugas_id" value="<?= $tugas->id ?>">

<div class="form-group">
    <label>Upload File Excel</label>
    <input type="file" name="file" class="form-control" accept=".xls,.xlsx" required>
    <small class="text-muted">
        Format: Excel (.xls / .xlsx)
    </small>
</div>

<div class="form-group">
    <label>Keterangan</label>
    <textarea name="keterangan" class="form-control" placeholder="Opsional"></textarea>
</div>

<button class="btn btn-success">
    <i class="fas fa-upload"></i> Upload Tugas
</button>

<a href="<?= base_url('siswa/tugas') ?>" class="btn btn-secondary">
    Kembali
</a>

</form>

</div>
</div>

</div>