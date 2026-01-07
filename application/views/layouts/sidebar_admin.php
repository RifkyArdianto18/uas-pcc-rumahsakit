<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?= site_url('admin/dashboard') ?>">
        <div class="sidebar-brand-icon">
            <i class="fas fa-hospital"></i>
        </div>
        <div class="sidebar-brand-text mx-3">RS Admin</div>
    </a>

    <hr class="sidebar-divider my-0">

    <li class="nav-item">
        <a class="nav-link" href="<?= site_url('admin/dashboard') ?>">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <hr class="sidebar-divider">

    <li class="nav-item">
        <a class="nav-link" href="<?= site_url('admin/pasien') ?>">
            <i class="fas fa-user-injured"></i>
            <span>Data Pasien</span>
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="<?= site_url('admin/dokter') ?>">
            <i class="fas fa-user-md"></i>
            <span>Data Dokter</span>
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="<?= site_url('admin/poli') ?>">
            <i class="fas fa-clinic-medical"></i>
            <span>Data Poli</span>
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="<?= site_url('admin/jadwal_dokter') ?>">
            <i class="fas fa-calendar-alt"></i>
            <span>Jadwal Dokter</span>
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="<?= site_url('admin/rekam_medis') ?>">
            <i class="fas fa-notes-medical"></i>
            <span>Rekam Medis</span>
        </a>
    </li>

    <hr class="sidebar-divider">

    <li class="nav-item">
        <a class="nav-link" href="<?= site_url('auth/logout') ?>">
            <i class="fas fa-sign-out-alt"></i>
            <span>Logout</span>
        </a>
    </li>

</ul>
