<?= $this->extend('layout/main') ?>

<?= $this->section('page_title') ?>
Dashboard
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<!-- Small boxes (Stat box) -->
<div class="row">
    <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3><?= esc($stats['mata_kuliah']) ?></h3>
                <p>Mata Kuliah</p>
            </div>
            <div class="icon">
                <i class="fas fa-book"></i>
            </div>
            <a href="<?= base_url('profil') ?>" class="small-box-footer">Lihat Detail <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3><?= esc($stats['sks']) ?></h3>
                <p>Total SKS</p>
            </div>
            <div class="icon">
                <i class="fas fa-layer-group"></i>
            </div>
            <a href="<?= base_url('profil') ?>" class="small-box-footer">Lihat Detail <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3><?= esc($stats['tugas']) ?></h3>
                <p>Tugas Selesai</p>
            </div>
            <div class="icon">
                <i class="fas fa-tasks"></i>
            </div>
            <a href="<?= base_url('profil') ?>" class="small-box-footer">Lihat Detail <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-danger">
            <div class="inner">
                <h3><?= esc($stats['ipk']) ?></h3>
                <p>IPK Sementara</p>
            </div>
            <div class="icon">
                <i class="fas fa-graduation-cap"></i>
            </div>
            <a href="<?= base_url('profil') ?>" class="small-box-footer">Lihat Detail <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
</div>
<!-- /.row -->

<div class="row">
    <div class="col-12">
        <div class="card card-primary card-outline">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-info-circle mr-1"></i> Selamat Datang</h3>
            </div>
            <div class="card-body">
                <p>Halo, <strong><?= esc($nama_user) ?></strong>! Selamat datang di Portal Akademik Mahasiswa berbasis <strong>CodeIgniter 4</strong> dan template <strong>AdminLTE 3.2</strong>.</p>
                <p class="mb-0">Halaman ini menggunakan struktur modular View Layouts CodeIgniter 4 (<code>header.php</code>, <code>topbar.php</code>, <code>sidebar.php</code>, <code>footer.php</code>, dan <code>main.php</code>). Silakan buka menu <a href="<?= base_url('profil') ?>">Profil Mahasiswa</a> untuk melihat biodata lengkap.</p>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
