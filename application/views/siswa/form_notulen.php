<div class="container-fluid">

<h3 class="mb-4">Form Notulen Rapat</h3>

<div class="card shadow">
<div class="card-body">

<form method="post" action="<?= base_url('siswa/submit_notulen') ?>">

<input type="hidden" name="tugas_id" value="<?= $tugas->id ?>">

<div class="form-group">
    <label>Hari / Tanggal</label>
    <input type="date" name="tanggal" class="form-control" required>
</div>

<div class="form-group">
    <label>Waktu</label>
    <input type="text" name="waktu" class="form-control" placeholder="08.00 - Selesai">
</div>

<div class="form-group">
    <label>Tempat</label>
    <input type="text" name="tempat" class="form-control">
</div>

<div class="form-group">
    <label>Pimpinan Rapat</label>
    <input type="text" name="pimpinan" class="form-control">
</div>

<div class="form-group">
    <label>Notulis</label>
    <input type="text" name="notulis" class="form-control">
</div>

<div class="form-group">
    <label>Peserta</label>
    <textarea name="peserta" class="form-control"></textarea>
</div>

<div class="form-group">
    <label>Agenda Rapat</label>
    <textarea name="agenda" class="form-control"></textarea>
</div>

<div class="form-group">
    <label>Hasil Pembahasan</label>
    <textarea name="hasil" class="form-control" rows="5"></textarea>
</div>

<div class="form-group">
    <label>Keputusan</label>
    <textarea name="keputusan" class="form-control"></textarea>
</div>

<div class="form-group">
    <label>Penutup</label>
    <textarea name="penutup" class="form-control"></textarea>
</div>

<button class="btn btn-success">Kirim</button>

</form>

</div>
</div>

</div>