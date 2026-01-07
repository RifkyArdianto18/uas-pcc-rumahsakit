<div id="content-wrapper" class="d-flex flex-column">
<div id="content">

<?php $this->load->view('layouts/topbar'); ?>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Data Pasien</h1>

    <a href="<?= site_url('admin/pasien/tambah') ?>" class="btn btn-primary mb-3">
        <i class="fas fa-plus"></i> Tambah Pasien
    </a>

    <div class="card shadow">
    <div class="card-body">

        <table class="table table-bordered table-hover">
            <thead class="thead-light">
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>NIK</th>
                    <th>JK</th>
                    <th>No HP</th>
                    <th>Alamat</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
            <?php if (empty($pasien)): ?>
                <tr>
                    <td colspan="6" class="text-center text-muted">
                        Data pasien belum tersedia
                    </td>
                </tr>
            <?php else: ?>
                <?php $no = 1; foreach ($pasien as $p): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $p->nama ?></td>
                        <td><?= $p->nik ?></td>
                        <td><?= $p->jenis_kelamin ?></td>
                        <td><?= $p->no_hp ?></td>
                        <td><?= $p->alamat ?></td>
                        <td>
                            <a href="<?= site_url('admin/pasien/edit/'.$p->pasien_id) ?>" 
                            class="btn btn-warning btn-sm">Edit</a>
                            <a href="<?= site_url('admin/pasien/hapus/'.$p->pasien_id) ?>" 
                            onclick="return confirm('Hapus data?')" 
                            class="btn btn-danger btn-sm">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
    </div>
</div>

</div>
</div>
