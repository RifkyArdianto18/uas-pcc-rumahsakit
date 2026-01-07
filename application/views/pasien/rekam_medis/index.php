<div class="container-fluid">
    <h1 class="h3 mb-4">Riwayat Rekam Medis</h1>

    <div class="card shadow-sm">
        <div class="card-body">

            <table class="table table-bordered table-striped">
                <thead class="thead-light">
                    <tr>
                        <th width="5%">No</th>
                        <th>Tanggal</th>
                        <th>Dokter</th>
                        <th>Poli</th>
                        <th>Diagnosis</th>
                        <th>Tindakan</th>
                        <th>Resep</th>
                    </tr>
                </thead>

                <tbody>
                <?php if (empty($rekam_medis)): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted">
                            Belum ada rekam medis
                        </td>
                    </tr>
                <?php else: ?>
                    <?php $no = 1; foreach ($rekam_medis as $rm): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= date('d-m-Y', strtotime($rm->tanggal_kunjungan)) ?></td>
                        <td><?= $rm->nama_dokter ?></td>
                        <td><?= $rm->nama_poli ?></td>
                        <td><?= $rm->diagnosis ?></td>
                        <td><?= $rm->tindakan ?: '-' ?></td>
                        <td><?= $rm->resep ?: '-' ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>

        </div>
    </div>
</div>
