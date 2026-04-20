<div class="container-fluid">

<h2>Revisi Tugas</h2>

<form method="post" action="<?= base_url('siswa/update/'.$data->id) ?>" enctype="multipart/form-data">

<textarea name="isi" class="form-control mb-2"><?= $data->isi ?></textarea>

<input type="file" name="file" class="form-control mb-2">

<button class="btn btn-success">Update</button>

</form>

</div>