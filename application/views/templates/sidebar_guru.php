<ul class="navbar-nav bg-gradient-success sidebar sidebar-dark accordion">

    <a class="sidebar-brand d-flex align-items-center justify-content-center">
        <div class="sidebar-brand-text">GURU MAJEPE</div>
    </a>

    <hr class="sidebar-divider">

    <li class="nav-item">
        <a class="nav-link" href="<?= base_url('guru/dashboard') ?>">
            <i class="fas fa-home"></i>
            <span>Dashboard</span>
        </a>
    </li>
    
    <hr class="sidebar-divider">
    <li class="nav-item">
    <a class="nav-link" href="<?= base_url('guru/klasifikasi') ?>">
        <i class="fas fa-folder"></i>
        <span>Kode Klasifikasi</span>
    </a>
</li>

    <div class="sidebar-heading">Tugas</div>

    <li class="nav-item">
        <a class="nav-link" href="<?= base_url('guru/tugas') ?>">
            <i class="fas fa-book"></i>
            <span>Data Tugas</span>
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="<?= base_url('guru/tambah_tugas') ?>">
            <i class="fas fa-plus"></i>
            <span>Buat Tugas</span>
        </a>
    </li>
    <li class="nav-item">
    <a class="nav-link" href="<?= base_url('guru/progres_tugas') ?>">
        <i class="fas fa-chart-bar"></i>
        <span>Progres Tugas</span>
    </a>
</li>
    <li class="nav-item">
    <a class="nav-link" href="<?= base_url('guru/pengumpulan') ?>">
        <i class="fas fa-check"></i>
        <span>Penilaian Tugas</span>
    </a>
</li>
    <hr class="sidebar-divider">

    <li class="nav-item">
        <a class="nav-link" href="<?= base_url('auth/logout') ?>">
            <i class="fas fa-sign-out-alt"></i>
            <span>Logout</span>
        </a>
    </li>

</ul>