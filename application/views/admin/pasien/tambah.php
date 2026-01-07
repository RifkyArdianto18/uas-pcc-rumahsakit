<div id="content-wrapper">
<div id="content">
<?php $this->load->view('layouts/topbar'); ?>

<div class="container-fluid">
<h1 class="h3 mb-4">Tambah Pasien</h1>

<form method="post">
    <input class="form-control mb-2" name="nama" placeholder="Nama" required>
    <input class="form-control mb-2" name="nik" placeholder="NIK" required>

    <select class="form-control mb-2" name="jenis_kelamin">
        <option value="L">Laki-laki</option>
        <option value="P">Perempuan</option>
    </select>

    <input class="form-control mb-2" name="no_hp" placeholder="No HP">
    <textarea class="form-control mb-2" name="alamat" placeholder="Alamat"></textarea>

    <input class="form-control mb-2" name="username" placeholder="Username" required>
    <input class="form-control mb-2" type="password" name="password" placeholder="Password" required>

    <button class="btn btn-success">Simpan</button>
    <a href="<?= site_url('admin/pasien') ?>" class="btn btn-secondary">Kembali</a>
</form>

</div>
</div>
</div>
