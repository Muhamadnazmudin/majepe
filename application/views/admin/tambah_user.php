<div class="container-fluid">

<h1>Tambah User</h1>

<form method="post">

<input type="text" name="nama" class="form-control mb-2" placeholder="Nama">

<input type="email" name="email" class="form-control mb-2" placeholder="Email">

<input type="password" name="password" class="form-control mb-2" placeholder="Password">

<select name="role" class="form-control mb-2">
    <option value="admin">Admin</option>
    <option value="guru">Guru</option>
    <option value="siswa">Siswa</option>
</select>

<input type="text" name="nis" class="form-control mb-2" placeholder="NIS (siswa)">
<input type="text" name="nip" class="form-control mb-2" placeholder="NIP (guru)">

<button class="btn btn-success">Simpan</button>

</form>

</div>