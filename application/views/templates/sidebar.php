<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="#">
        <div class="sidebar-brand-text mx-3">MAJEPE</div>
    </a>

    <hr class="sidebar-divider">

    <!-- Dashboard -->
    <li class="nav-item">
        <a class="nav-link" href="<?= base_url('admin/dashboard') ?>">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <hr class="sidebar-divider">

    <!-- MASTER DATA -->
    <div class="sidebar-heading">Master Data</div>

    <li class="nav-item">
        <a class="nav-link" href="<?= base_url('admin/users') ?>">
            <i class="fas fa-users"></i>
            <span>Manajemen User</span>
        </a>
    </li>
<li class="nav-item">
    <a class="nav-link" href="<?= base_url('admin/siswa') ?>">
        <i class="fas fa-user-graduate"></i>
        <span>Data Siswa</span>
    </a>
</li>
    <li class="nav-item">
        <a class="nav-link" href="<?= base_url('admin/kelas') ?>">
            <i class="fas fa-school"></i>
            <span>Kelas</span>
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="<?= base_url('admin/jenis_tugas') ?>">
            <i class="fas fa-tasks"></i>
            <span>Jenis Tugas</span>
        </a>
    </li>

    <hr class="sidebar-divider">

    <!-- MANAJEMEN TUGAS -->
    <div class="sidebar-heading">Tugas</div>

    <li class="nav-item">
        <a class="nav-link" href="#">
            <i class="fas fa-book"></i>
            <span>Semua Tugas</span>
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="#">
            <i class="fas fa-file-alt"></i>
            <span>Pengumpulan</span>
        </a>
    </li>

    <hr class="sidebar-divider">

    <!-- LAPORAN -->
    <div class="sidebar-heading">Laporan</div>

    <li class="nav-item">
        <a class="nav-link" href="#">
            <i class="fas fa-chart-bar"></i>
            <span>Laporan Nilai</span>
        </a>
    </li>

    <hr class="sidebar-divider">

    <!-- LOGOUT -->
    <li class="nav-item">
        <a class="nav-link" href="<?= base_url('auth/logout') ?>">
            <i class="fas fa-sign-out-alt"></i>
            <span>Logout</span>
        </a>
    </li>

</ul>