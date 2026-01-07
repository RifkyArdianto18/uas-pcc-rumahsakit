<?php $this->load->view('layouts/topbar'); ?>

<div class="container-fluid">

<h1 class="h3 mb-4 text-gray-800">Profil Dokter</h1>

<div class="card shadow">
<div class="card-body">

<?php if (empty($dokter)): ?>
    <div class="alert alert-warning">
        Data profil dokter belum tersedia.
        Silakan hubungi admin.
    </div>
<?php else: ?>

<a href="<?= site_url('dokter/profil/edit') ?>"
   class="btn btn-warning mb-3">
   <i class="fas fa-edit"></i> Edit Profil
</a>

<table class="table table-bordered">
    <tr>
        <th width="200">Nama Dokter</th>
        <td><?= $dokter->nama_dokter ?></td>
    </tr>
    <tr>
        <th>Spesialis</th>
        <td><?= $dokter->spesialis ?></td>
    </tr>
    <tr>
        <th>No HP</th>
        <td><?= $dokter->no_hp ?></td>
    </tr>
    <tr>
        <th>Poli</th>
        <td><?= $dokter->nama_poli ?? '-' ?></td>
    </tr>
</table>

<?php endif ?>

</div>
</div>

</div>
