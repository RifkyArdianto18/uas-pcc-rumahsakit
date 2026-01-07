<div id="content-wrapper" class="d-flex flex-column">
<div id="content">

<?php $this->load->view('layouts/topbar'); ?>

<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">Data Poli</h1>

    <a href="<?= site_url('admin/poli/tambah') ?>" class="btn btn-primary mb-3">
        <i class="fas fa-plus"></i> Tambah Poli
    </a>

    <div class="card shadow">
    <div class="card-body">

    <table class="table table-bordered">
        <thead class="thead-light">
        <tr>
            <th width="60">No</th>
            <th>Nama Poli</th>
            <th width="150">Aksi</th>
        </tr>
        </thead>

        <tbody>
        <?php if (empty($poli)): ?>
            <tr>
                <td colspan="3" class="text-center text-muted">
                    Data poli belum tersedia
                </td>
            </tr>
        <?php else: ?>
            <?php $no=1; foreach ($poli as $p): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $p->nama_poli ?></td>
                <td>
                    <a href="<?= site_url('admin/poli/edit/'.$p->poli_id) ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="<?= site_url('admin/poli/hapus/'.$p->poli_id) ?>" 
                       onclick="return confirm('Hapus data?')" 
                       class="btn btn-danger btn-sm">Hapus</a>
                </td>
            </tr>
            <?php endforeach ?>
        <?php endif; ?>
        </tbody>
    </table>

    </div>
    </div>

</div>
</div>
</div>
