<div class="container-fluid">

<h1 class="h3 mb-4 text-gray-800">Jadwal Pemeriksaan</h1>

<table class="table table-bordered">
<thead class="thead-light">
<tr>
    <th>No</th>
    <th>Nama Pasien</th>
    <th>Poli</th>
    <th>Tanggal</th>
    <th>Aksi</th>
</tr>
</thead>

<tbody>
<?php if (empty($pasien)): ?>
<tr>
    <td colspan="5" class="text-center text-muted">
        Belum ada pasien mendaftar
    </td>
</tr>
<?php else: $no=1; foreach ($pasien as $p): ?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $p->nama_pasien ?></td>
    <td><?= $p->nama_poli ?></td>
    <td><?= date('d-m-Y', strtotime($p->tanggal_kunjungan)) ?></td>
    <td>
    <?php if ($p->status == 'menunggu'): ?>
        <a href="<?= site_url('dokter/rekam_medis/tambah/'.$p->pendaftaran_id) ?>"
        class="btn btn-sm btn-primary">
        Periksa
        </a>
    <?php else: ?>
        <span class="badge badge-success">Selesai</span>
    <?php endif; ?>
    </td>
</tr>
<?php endforeach; endif; ?>
</tbody>
</table>

</div>
