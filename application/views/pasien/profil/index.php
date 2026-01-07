<div class="container-fluid">

<h1 class="h3 mb-4 text-gray-800">Profil Saya</h1>

<div class="card shadow">
<div class="card-body">

<?php if (empty($pasien)): ?>
    <div class="alert alert-warning">
        Data profil belum tersedia.
        Silakan hubungi admin.
    </div>
<?php else: ?>

<a href="<?= site_url('pasien/profil/edit') ?>" class="btn btn-warning mb-3">
    <i class="fas fa-edit"></i> Edit Profil
</a>

<table class="table table-bordered">
    <tr>
        <th width="200">No. Rekam Medis</th>
        <td><?= $pasien->no_rm ?? '-' ?></td>
    </tr>
    <tr>
        <th>Nama</th>
        <td><?= $pasien->nama ?></td>
    </tr>
    <tr>
        <th>NIK</th>
        <td><?= $pasien->nik ?></td>
    </tr>
    <tr>
        <th>Jenis Kelamin</th>
        <td>
            <?= $pasien->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' ?>
        </td>
    </tr>
    <tr>
        <th>Tempat Lahir</th>
        <td><?= $pasien->tempat_lahir ?? '-' ?></td>
    </tr>
    <tr>
        <th>Tanggal Lahir</th>
        <td>
            <?= $pasien->tanggal_lahir
                ? date('d-m-Y', strtotime($pasien->tanggal_lahir))
                : '-' ?>
        </td>
    </tr>
    <tr>
        <th>No HP</th>
        <td><?= $pasien->no_hp ?? '-' ?></td>
    </tr>
    <tr>
        <th>Email</th>
        <td><?= $pasien->email ?? '-' ?></td>
    </tr>
    <tr>
        <th>Alamat</th>
        <td><?= $pasien->alamat ?? '-' ?></td>
    </tr>
</table>

<?php endif; ?>

</div>
</div>

</div>
