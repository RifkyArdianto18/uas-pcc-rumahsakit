<?php $this->load->view('layouts/topbar'); ?>

<div class="container-fluid">

<h1 class="h3 mb-4 text-gray-800">Edit Profil Dokter</h1>

<div class="card shadow">
<div class="card-body">

<form method="post">

<div class="form-group">
    <label>Nama Dokter</label>
    <input type="text"
           name="nama_dokter"
           class="form-control"
           value="<?= $dokter->nama_dokter ?>"
           required>
</div>

<div class="form-group">
    <label>No HP</label>
    <input type="text"
           name="no_hp"
           class="form-control"
           value="<?= $dokter->no_hp ?>">
</div>

<div class="form-group">
    <label>Spesialis</label>
    <input type="text"
           class="form-control"
           value="<?= $dokter->spesialis ?>"
           readonly>
</div>

<div class="form-group">
    <label>Poli</label>
    <input type="text"
           class="form-control"
           value="<?= $dokter->nama_poli ?? '-' ?>"
           readonly>
</div>

<button class="btn btn-success">
    <i class="fas fa-save"></i> Simpan
</button>

<a href="<?= site_url('dokter/profil') ?>"
   class="btn btn-secondary">
   Kembali
</a>

</form>

</div>
</div>

</div>
