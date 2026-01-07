<div class="container-fluid">

<h1 class="h3 mb-4 text-gray-800">Pendaftaran Saya</h1>

<a href="<?= site_url('pasien/pendaftaran/tambah') ?>" 
   class="btn btn-primary mb-3">
   <i class="fas fa-plus"></i> Daftar Berobat
</a>

<div class="card shadow">
<div class="card-body">

<table class="table table-bordered">
<thead class="thead-light">
<tr>
    <th>No</th>
    <th>Dokter</th>
    <th>Poli</th>
    <th>Tanggal</th>
    <th>Status</th>
</tr>
</thead>
<tbody>

<?php if (empty($pendaftaran)): ?>
<tr>
    <td colspan="5" class="text-center text-muted">
        Belum ada pendaftaran
    </td>
</tr>
<?php else: ?>
<?php $no=1; foreach ($pendaftaran as $p): ?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $p->nama_dokter ?></td>
    <td><?= $p->nama_poli ?></td>
    <td><?= date('d-m-Y', strtotime($p->tanggal_kunjungan)) ?></td>
    <td>
        <span class="badge badge-info">
            <?= ucfirst($p->status) ?>
        </span>
    </td>
</tr>
<?php endforeach ?>
<?php endif ?>

</tbody>
</table>

</div>
</div>

</div>
