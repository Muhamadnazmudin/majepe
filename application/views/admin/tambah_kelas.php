<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">Tambah Kelas</h1>

    <form method="post">

        <div class="form-group">
            <label>Nama Kelas</label>
            <input type="text" name="nama_kelas" class="form-control" placeholder="Contoh: X OTKP 1" required>
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="<?= base_url('admin/kelas') ?>" class="btn btn-secondary">Kembali</a>

    </form>

</div>