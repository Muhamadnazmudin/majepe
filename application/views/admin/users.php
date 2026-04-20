<div class="container-fluid">

<h1 class="h3 mb-4 text-gray-800">Manajemen User</h1>

<a href="<?= base_url('admin/users/tambah') ?>" class="btn btn-primary mb-3">
    + Tambah User
</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Nama</th>
            <th>Email</th>
            <th>Role</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach($users as $u): ?>
        <tr>
            <td><?= $u->nama ?></td>
            <td><?= $u->email ?></td>
            <td><?= $u->role ?></td>
            <td>
                <a href="<?= base_url('admin/users/edit/'.$u->id) ?>" class="btn btn-warning btn-sm">Edit</a>
                <a href="<?= base_url('admin/users/hapus/'.$u->id) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus?')">Hapus</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>

</table>

</div>