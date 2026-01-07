<?php $this->load->view('layouts/topbar'); ?>

<div class="container-fluid">
<h1 class="h3 mb-4 text-gray-800">Ubah Password</h1>

<?php if ($this->session->flashdata('error')): ?>
<div class="alert alert-danger">
    <?= $this->session->flashdata('error') ?>
</div>
<?php endif ?>

<?php if ($this->session->flashdata('success')): ?>
<div class="alert alert-success">
    <?= $this->session->flashdata('success') ?>
</div>
<?php endif ?>

<div class="card shadow">
<div class="card-body">

<form method="post">
    <div class="form-group">
        <label>Password Lama</label>
        <input type="password" name="password_lama" class="form-control" required>
    </div>

    <div class="form-group">
        <label>Password Baru</label>
        <input type="password" name="password_baru" class="form-control" required>
    </div>

    <div class="form-group">
        <label>Ulangi Password Baru</label>
        <input type="password" name="password_ulang" class="form-control" required>
    </div>

    <button class="btn btn-success">
        <i class="fas fa-key"></i> Simpan
    </button>
</form>

</div>
</div>
</div>
