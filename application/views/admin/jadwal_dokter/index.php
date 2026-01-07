<div class="container-fluid">
    <h1 class="h3 mb-4">Jadwal Dokter</h1>

    <a href="<?= site_url('admin/jadwal_dokter/tambah') ?>"
       class="btn btn-primary mb-3">
        + Tambah Jadwal
    </a>

    <table class="table table-bordered">
        <thead class="thead-light">
            <tr>
                <th>No</th>
                <th>Dokter</th>
                <th>Poli</th>
                <th>Hari</th>
                <th>Jam</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php if (empty($jadwal)): ?>
            <tr>
                <td colspan="6" class="text-center text-muted">
                    Jadwal belum tersedia
                </td>
            </tr>
        <?php else: $no=1; foreach ($jadwal as $j): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $j->nama_dokter ?></td>
                <td><?= $j->nama_poli ?></td>
                <td><?= $j->hari ?></td>
                <td><?= $j->jam_mulai ?> - <?= $j->jam_selesai ?></td>
                <td>
                    <a href="<?= site_url('admin/jadwal_dokter/edit/'.$j->jadwal_id) ?>"
                       class="btn btn-warning btn-sm">Edit</a>
                    <a href="<?= site_url('admin/jadwal_dokter/hapus/'.$j->jadwal_id) ?>"
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Hapus jadwal ini?')">
                       Hapus
                    </a>
                </td>
            </tr>
        <?php endforeach; endif ?>
        </tbody>
    </table>
</div>
