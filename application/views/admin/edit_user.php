<div class="container-fluid">

<h1 class="h3 mb-4 text-gray-800">Edit User</h1>

<div class="card shadow">
<div class="card-body">

<form method="post">

<!-- NAMA -->
<div class="form-group">
    <label>Nama Lengkap</label>
    <input type="text" name="nama" value="<?= $user->nama ?>" 
        class="form-control" required>
</div>

<!-- EMAIL -->
<div class="form-group">
    <label>Email</label>
    <input type="email" name="email" value="<?= $user->email ?>" 
        class="form-control">
</div>

<!-- PASSWORD -->
<div class="form-group">
    <label>Password</label>
    <input type="password" name="password" 
        class="form-control" placeholder="Kosongkan jika tidak diubah">
    <small class="text-muted">Isi jika ingin mengganti password</small>
</div>

<!-- ROLE -->
<div class="form-group">
    <label>Role</label>
    <select name="role" class="form-control" id="roleSelect">
        <option value="admin" <?= $user->role=='admin'?'selected':'' ?>>Admin</option>
        <option value="guru" <?= $user->role=='guru'?'selected':'' ?>>Guru</option>
        <option value="siswa" <?= $user->role=='siswa'?'selected':'' ?>>Siswa</option>
    </select>
</div>

<!-- NISN (SISWA) -->
<div class="form-group" id="nisnField">
    <label>NISN</label>
    <input type="text" name="nisn" value="<?= $user->nisn ?? '' ?>" 
        class="form-control">
</div>

<!-- NIP (GURU) -->
<div class="form-group" id="nipField">
    <label>NIP</label>
    <input type="text" name="nip" value="<?= $user->nip ?? '' ?>" 
        class="form-control">
</div>

<button class="btn btn-primary">Update</button>

</form>

</div>
</div>

</div>

<script>
function toggleField(){
    let role = document.getElementById('roleSelect').value;

    document.getElementById('nisnField').style.display = 
        (role === 'siswa') ? 'block' : 'none';

    document.getElementById('nipField').style.display = 
        (role === 'guru') ? 'block' : 'none';
}

// jalankan saat load
toggleField();

// jalankan saat berubah
document.getElementById('roleSelect').addEventListener('change', toggleField);
</script>