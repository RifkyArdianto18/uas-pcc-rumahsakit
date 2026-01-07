<div id="content-wrapper">
<div id="content">
<?php $this->load->view('layouts/topbar'); ?>

<div class="container-fluid">
<h1 class="h3 mb-4">Edit Dokter</h1>

<form method="post">

    <label>Poli</label>
    <select name="poli_id" class="form-control mb-2" required>
        <?php foreach ($poli as $p): ?>
            <option value="<?= $p->poli_id ?>"
                <?= $dokter->poli_id == $p->poli_id ? 'selected' : '' ?>>
                <?= $p->nama_poli ?>
            </option>
        <?php endforeach; ?>
    </select>

    <input class="form-control mb-2" name="nama_dokter" value="<?= $dokter->nama_dokter ?>" required>
    <input class="form-control mb-2" name="spesialis" value="<?= $dokter->spesialis ?>" required>
    <input class="form-control mb-2" name="no_hp" value="<?= $dokter->no_hp ?>">
    <input class="form-control mb-2" name="username" value="<?= $dokter->username ?>" required>

    <button class="btn btn-success">Update</button>
    <a href="<?= site_url('admin/dokter') ?>" class="btn btn-secondary">Kembali</a>
</form>

</div>
</div>
</div>
