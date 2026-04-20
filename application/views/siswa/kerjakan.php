<div class="container-fluid">

<h2><?= $tugas->judul ?></h2>

<p><?= $tugas->deskripsi ?></p>

<form method="post" action="<?= base_url('siswa/submit') ?>" enctype="multipart/form-data">

<input type="hidden" name="tugas_id" value="<?= $tugas->id ?>">

<textarea name="isi" class="form-control mb-2" placeholder="Isi jawaban (opsional)"></textarea>

<input type="file" name="file" class="form-control mb-2">

<button class="btn btn-success">Kirim</button>

</form>

</div>