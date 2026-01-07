<div class="container-fluid">

<h1 class="h3 mb-4 text-gray-800">Daftar Berobat</h1>

<div class="card shadow">
<div class="card-body">

<form method="post">

<div class="form-group">
    <label>Dokter</label>
    <select name="dokter_id" class="form-control" required>
        <option value="">-- Pilih Dokter --</option>
        <?php foreach ($dokter as $d): ?>
            <option value="<?= $d->dokter_id ?>">
                <?= $d->nama_dokter ?> (<?= $d->nama_poli ?>)
            </option>
        <?php endforeach ?>
    </select>
</div>

<div class="form-group">
    <label>Tanggal Kunjungan</label>
    <input type="date" name="tanggal_kunjungan"
           class="form-control" required>
</div>

<div class="form-group">
    <label>Keluhan</label>
    <textarea name="keluhan"
              class="form-control"
              rows="3"></textarea>
</div>

<button class="btn btn-success">
    <i class="fas fa-save"></i> Simpan
</button>

<a href="<?= site_url('pasien/pendaftaran') ?>"
   class="btn btn-secondary">
   Kembali
</a>

</form>

</div>
</div>

</div>
