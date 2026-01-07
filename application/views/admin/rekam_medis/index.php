<div id="content-wrapper" class="d-flex flex-column">
<div id="content">

<?php $this->load->view('layouts/topbar'); ?>

<div class="container-fluid">

<h1 class="h3 mb-4 text-gray-800">Laporan Rekam Medis</h1>

<a href="<?= site_url('admin/rekam_medis/cetak') ?>"
   target="_blank"
   class="btn btn-danger mb-3">
   <i class="fas fa-file-pdf"></i> Cetak PDF
</a>

<div class="card shadow mb-4">
<div class="card-body">
<div class="table-responsive">

<table class="table table-bordered">
<thead class="thead-light">
<tr>
    <th>No</th>
    <th>Pasien</th>
    <th>Dokter</th>
    <th>Diagnosis</th>
    <th>Tindakan</th>
    <th>Resep</th>
    <th>Tanggal</th>
</tr>
</thead>

<tbody>
<?php if (empty($rekam)): ?>
<tr>
    <td colspan="7" class="text-center text-muted">
        Data rekam medis belum tersedia
    </td>
</tr>
<?php else: ?>
<?php $no=1; foreach ($rekam as $r): ?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $r->nama_pasien ?></td>
    <td><?= $r->nama_dokter ?></td>
    <td><?= $r->diagnosis ?></td>
    <td><?= $r->tindakan ?></td>
    <td><?= $r->resep ?></td>
    <td><?= date('d-m-Y', strtotime($r->created_at)) ?></td>
</tr>
<?php endforeach ?>
<?php endif ?>
</tbody>

</table>

</div>
</div>
</div>

</div>
</div>
</div>
