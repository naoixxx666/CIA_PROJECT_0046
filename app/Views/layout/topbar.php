<!-- Navbar -->
<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
            <a href="<?= base_url('/') ?>" class="nav-link">Home</a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
            <a href="<?= base_url('profil') ?>" class="nav-link">Profil</a>
        </li>
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
        <li class="nav-item dropdown user-menu">
            <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">
                <img src="<?= base_url('assets/img/foto_profil.jpg') ?>" class="user-image img-circle elevation-2" style="object-fit:cover;" alt="User Image">
                <span class="d-none d-md-inline"><?= esc($nama_user ?? 'Nama Mahasiswa') ?></span>
            </a>
            <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                <!-- User image -->
                <li class="user-header bg-primary">
                    <img src="<?= base_url('assets/img/foto_profil.jpg') ?>" class="img-circle elevation-2" style="object-fit:cover;" alt="User Image">
                    <p>
                        <?= esc($nama_user ?? 'Nama Mahasiswa') ?>
                        <small>NIM: <?= esc($nim_user ?? 'NIM') ?></small>
                    </p>
                </li>
                <!-- Menu Footer-->
                <li class="user-footer">
                    <a href="<?= base_url('profil') ?>" class="btn btn-default btn-flat">Profil</a>
                    <a href="#" class="btn btn-default btn-flat float-right">Logout</a>
                </li>
            </ul>
        </li>
    </ul>
</nav>
<!-- /.navbar -->
