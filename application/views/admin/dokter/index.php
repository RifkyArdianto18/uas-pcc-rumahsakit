<div id="content-wrapper" class="d-flex flex-column">
<div id="content">

<?php $this->load->view('layouts/topbar'); ?>

<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">Data Dokter</h1>

    <a href="<?= site_url('admin/dokter/tambah') ?>" class="btn btn-primary mb-3">
        <i class="fas fa-plus"></i> Tambah Dokter
    </a>

    <div class="card shadow">
    <div class="card-body">

    <table class="table table-bordered table-hover">
        <thead class="thead-light">
            <tr>
                <th width="60">No</th>
                <th>Nama Dokter</th>
                <th>Spesialis</th>
                <th>No HP</th>
                <th>Poli</th>
                <th width="160">Aksi</th>
            </tr>
        </thead>

        <tbody>
        <?php if (empty($dokter)): ?>
            <tr>
                <td colspan="6" class="text-center text-muted">
                    Data dokter belum tersedia
                </td>
            </tr>
        <?php else: ?>
            <?php $no = 1; foreach ($dokter as $d): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $d->nama_dokter ?></td>
                    <td><?= $d->spesialis ?></td>
                    <td><?= $d->no_hp ?></td>
                    <td><?= $d->nama_poli ?? '-' ?></td>
                    <td>
                        <a href="<?= site_url('admin/dokter/edit/'.$d->dokter_id) ?>" 
                           class="btn btn-warning btn-sm">Edit</a>
                        <a href="<?= site_url('admin/dokter/hapus/'.$d->dokter_id) ?>" 
                           onclick="return confirm('Hapus data dokter?')" 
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
