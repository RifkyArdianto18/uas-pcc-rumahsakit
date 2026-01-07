<div id="content-wrapper">
<div id="content">
<?php $this->load->view('layouts/topbar'); ?>

<div class="container-fluid">
<h1 class="h3 mb-4">Tambah Dokter</h1>

<form method="post">

    <label>Poli</label>
    <select name="poli_id" class="form-control mb-2" required>
        <option value="">-- Pilih Poli --</option>
        <?php foreach ($poli as $p): ?>
            <option value="<?= $p->poli_id ?>">
                <?= $p->nama_poli ?>
            </option>
        <?php endforeach; ?>
    </select>

    <input class="form-control mb-2" name="nama_dokter" placeholder="Nama Dokter" required>
    <input class="form-control mb-2" name="spesialis" placeholder="Spesialis" required>
    <input class="form-control mb-2" name="no_hp" placeholder="No HP">

    <input class="form-control mb-2" name="username" placeholder="Username" required>
    <input class="form-control mb-2" type="password" name="password" placeholder="Password" required>

    <button class="btn btn-success">Simpan</button>
    <a href="<?= site_url('admin/dokter') ?>" class="btn btn-secondary">Kembali</a>
</form>

</div>
</div>
</div>
