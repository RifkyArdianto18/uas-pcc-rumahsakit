<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center"
       href="<?= site_url('dokter/dashboard') ?>">
        <div class="sidebar-brand-icon">
            <i class="fas fa-user-md"></i>
        </div>
        <div class="sidebar-brand-text mx-3">Dokter</div>
    </a>

    <hr class="sidebar-divider my-0">

    <li class="nav-item">
        <a class="nav-link" href="<?= site_url('dokter/dashboard') ?>">
            <i class="fas fa-home"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="<?= site_url('dokter/profil') ?>">
            <i class="fas fa-user-md"></i>
            <span>Profil Saya</span>
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="<?= site_url('dokter/jadwal') ?>">
            <i class="fas fa-calendar-alt"></i>
            <span>Jadwal Saya</span>
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="<?= site_url('dokter/rekam_medis') ?>">
            <i class="fa fa-notes-medical"></i> 
            <span>Rekam Medis</span>
        </a>
    </li>


    <li class="nav-item">
        <a class="nav-link" href="<?= site_url('dokter/password') ?>">
            <i class="fas fa-key"></i>
            <span>Ubah Password</span>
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
