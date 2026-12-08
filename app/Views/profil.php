<?= $this->extend('layout/main') ?>

<?= $this->section('page_title') ?>
Profil Mahasiswa
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-4">
        <!-- Profile Image -->
        <div class="card card-primary card-outline">
            <div class="card-body box-profile">
                <div class="text-center">
                    <img class="profile-user-img img-fluid img-circle"
                         style="width:100px;height:100px;object-fit:cover;"
                         src="<?= base_url('assets/img/foto_profil.jpg') ?>"
                         alt="Foto Profil Mahasiswa">
                </div>

                <h3 class="profile-username text-center"><?= esc($mhs['nama']) ?></h3>
                <p class="text-muted text-center"><?= esc($mhs['prodi']) ?></p>

                <ul class="list-group list-group-unbordered mb-3">
                    <li class="list-group-item">
                        <b>NIM</b> <a class="float-right"><?= esc($mhs['nim']) ?></a>
                    </li>
                    <li class="list-group-item">
                        <b>Semester</b> <a class="float-right"><?= esc($mhs['semester']) ?></a>
                    </li>
                    <li class="list-group-item">
                        <b>Status</b> <span class="badge badge-success float-right">Aktif</span>
                    </li>
                </ul>

                <a href="<?= base_url('/') ?>" class="btn btn-primary btn-block">
                    <i class="fas fa-arrow-left mr-1"></i> Kembali ke Dashboard
                </a>
            </div>
            <!-- /.card-body -->
        </div>
        <!-- /.card -->
    </div>
    <!-- /.col -->

    <div class="col-md-8">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-id-card mr-1"></i> Biodata Mahasiswa</h3>
            </div>
            <div class="card-body p-0">
                <table class="table table-striped mb-0">
                    <tbody>
                        <tr>
                            <th style="width: 30%;">Nama Lengkap</th>
                            <td><?= esc($mhs['nama']) ?></td>
                        </tr>
                        <tr>
                            <th>NIM</th>
                            <td><?= esc($mhs['nim']) ?></td>
                        </tr>
                        <tr>
                            <th>Program Studi</th>
                            <td><?= esc($mhs['prodi']) ?></td>
                        </tr>
                        <tr>
                            <th>Fakultas</th>
                            <td><?= esc($mhs['fakultas']) ?></td>
                        </tr>
                        <tr>
                            <th>Semester</th>
                            <td><?= esc($mhs['semester']) ?></td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td><?= esc($mhs['email']) ?></td>
                        </tr>
                        <tr>
                            <th>Alamat</th>
                            <td><?= esc($mhs['alamat']) ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <!-- /.col -->
</div>
<?= $this->endSection() ?>
