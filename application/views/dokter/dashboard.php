<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">
        Selamat Datang,
        <?= (!empty($dokter) && is_object($dokter))
            ? $dokter->nama_dokter
            : 'Dokter' ?>
    </h1>

    <div class="card shadow mb-4">
        <div class="card-header">
            Jadwal Praktik Saya
        </div>
        <div class="card-body">

            <table class="table table-bordered">
                <thead class="thead-light">
                    <tr>
                        <th>Poli</th>
                        <th>Hari</th>
                        <th>Jam</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($jadwal)): ?>
                    <tr>
                        <td colspan="3" class="text-center text-muted">
                            Jadwal belum tersedia
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($jadwal as $j): ?>
                    <tr>
                        <td><?= $j->nama_poli ?></td>
                        <td><?= $j->hari ?></td>
                        <td><?= $j->jam_mulai ?> - <?= $j->jam_selesai ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>

        </div>
    </div>

</div>
