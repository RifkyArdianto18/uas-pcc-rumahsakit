<div class="container-fluid">

<h1 class="h3 mb-4 text-gray-800">Rekam Medis Pasien</h1>

<table class="table table-bordered">
<thead class="thead-light">
<tr>
    <th>No</th>
    <th>Nama Pasien</th>
    <th>Diagnosis</th>
    <th>Tindakan</th>
    <th>Resep</th>
    <th>Tanggal</th>
</tr>
</thead>

<tbody>
<?php if (empty($rekam)): ?>
<tr>
    <td colspan="6" class="text-center text-muted">
        Belum ada rekam medis
    </td>
</tr>
<?php else: ?>
<?php $no=1; foreach ($rekam as $r): ?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $r->nama_pasien ?></td>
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
