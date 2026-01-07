<div class="container-fluid">
    <h1 class="h3 mb-4">Tambah Jadwal Dokter</h1>

    <form method="post">
        <div class="form-group">
            <label>Dokter</label>
            <select name="dokter_id" class="form-control" required>
                <option value="">-- Pilih Dokter --</option>
                <?php foreach ($dokter as $d): ?>
                    <option value="<?= $d->dokter_id ?>">
                        <?= $d->nama_dokter ?>
                    </option>
                <?php endforeach ?>
            </select>
        </div>

        <div class="form-group">
            <label>Poli</label>
            <select name="poli_id" class="form-control" required>
                <?php foreach ($poli as $p): ?>
                    <option value="<?= $p->poli_id ?>">
                        <?= $p->nama_poli ?>
                    </option>
                <?php endforeach ?>
            </select>
        </div>

        <div class="form-group">
            <label>Hari</label>
            <select name="hari" class="form-control">
                <option>Senin</option>
                <option>Selasa</option>
                <option>Rabu</option>
                <option>Kamis</option>
                <option>Jumat</option>
                <option>Sabtu</option>
            </select>
        </div>

        <div class="row">
            <div class="col">
                <label>Jam Mulai</label>
                <input type="time" name="jam_mulai" class="form-control" required>
            </div>
            <div class="col">
                <label>Jam Selesai</label>
                <input type="time" name="jam_selesai" class="form-control" required>
            </div>
        </div>

        <br>
        <button class="btn btn-success">Simpan</button>
        <a href="<?= site_url('admin/jadwal_dokter') ?>"
           class="btn btn-secondary">Kembali</a>
    </form>
</div>
