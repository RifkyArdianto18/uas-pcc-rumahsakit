<div id="content-wrapper">
<div id="content">
<?php $this->load->view('layouts/topbar'); ?>

<div class="container-fluid">
<h1 class="h3 mb-4">Edit Pasien</h1>

<form method="post">
    <input class="form-control mb-2" name="nama" value="<?= $pasien->nama ?>" required>
    <input class="form-control mb-2" name="nik" value="<?= $pasien->nik ?>" required>

    <select class="form-control mb-2" name="jenis_kelamin">
        <option value="L" <?= $pasien->jenis_kelamin=='L'?'selected':'' ?>>Laki-laki</option>
        <option value="P" <?= $pasien->jenis_kelamin=='P'?'selected':'' ?>>Perempuan</option>
    </select>

    <input class="form-control mb-2" name="no_hp" value="<?= $pasien->no_hp ?>">
    <textarea class="form-control mb-2" name="alamat"><?= $pasien->alamat ?></textarea>

    <input class="form-control mb-2" name="username" value="<?= $pasien->username ?>" required>

    <button class="btn btn-success">Update</button>
    <a href="<?= site_url('admin/pasien') ?>" class="btn btn-secondary">Kembali</a>
</form>

</div>
</div>
</div>
