<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">Isi Rekam Medis</h1>

    <!-- Info Pasien -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <table class="table table-sm table-borderless mb-0">
                <tr>
                    <th width="150">Nama Pasien</th>
                    <td>: <?= $pendaftaran->nama_pasien ?></td>
                </tr>
                <tr>
                    <th>Tanggal Kunjungan</th>
                    <td>: <?= date('d-m-Y', strtotime($pendaftaran->tanggal_kunjungan)) ?></td>
                </tr>
                <tr>
                    <th>Keluhan</th>
                    <td>: <?= $pendaftaran->keluhan ?></td>
                </tr>
            </table>
        </div>
    </div>

    <!-- Form Rekam Medis -->
    <div class="card shadow">
        <div class="card-body">
            <form method="post">

                <div class="form-group">
                    <label><strong>Diagnosis</strong></label>
                    <textarea name="diagnosis" class="form-control" rows="3"
                              placeholder="Masukkan diagnosis pasien..." required></textarea>
                </div>

                <div class="form-group">
                    <label><strong>Tindakan</strong></label>
                    <textarea name="tindakan" class="form-control" rows="3"
                              placeholder="Masukkan tindakan medis..." required></textarea>
                </div>

                <div class="form-group">
                    <label><strong>Resep</strong></label>
                    <textarea name="resep" class="form-control" rows="3"
                              placeholder="Masukkan resep obat (jika ada)..."></textarea>
                </div>

                <div class="text-right">
                    <a href="<?= site_url('dokter/jadwal') ?>" class="btn btn-secondary">
                        Kembali
                    </a>
                    <button type="submit" class="btn btn-success">
                        Simpan Rekam Medis
                    </button>
                </div>

            </form>
        </div>
    </div>

</div>
