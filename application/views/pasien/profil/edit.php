<div class="container-fluid">

<h1 class="h3 mb-4 text-gray-800">Edit Profil Saya</h1>

<?php if ($this->session->flashdata('error')): ?>
<div class="alert alert-danger">
    <?= $this->session->flashdata('error') ?>
</div>
<?php endif; ?>

<div class="card shadow">
<div class="card-body">

<form method="post">

<div class="form-group">
    <label>Tempat Lahir</label>
    <input type="text" name="tempat_lahir"
        value="<?= $pasien->tempat_lahir ?>"
        class="form-control">
</div>

<div class="form-group">
    <label>Tanggal Lahir</label>
    <input type="date" name="tanggal_lahir"
        value="<?= $pasien->tanggal_lahir ?>"
        class="form-control">
</div>

<div class="form-group">
    <label>Email</label>
    <input type="email" name="email"
        value="<?= $pasien->email ?>"
        class="form-control">
</div>

<div class="form-group">
    <label>No HP <span class="text-danger">*</span></label>
    <input type="text" name="no_hp"
        value="<?= $pasien->no_hp ?>"
        class="form-control" required>
</div>

<div class="form-group">
    <label>Alamat</label>
    <textarea name="alamat" class="form-control" rows="3"><?= $pasien->alamat ?></textarea>
</div>

<button type="submit" class="btn btn-primary">
    <i class="fas fa-save"></i> Simpan
</button>

<a href="<?= site_url('pasien/profil') ?>" class="btn btn-secondary">
    Kembali
</a>

</form>

</div>
</div>

</div>
