<!DOCTYPE html>
<html>
<head>
    <title><?= $title ?></title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; }
        h2 { text-align: center; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td {
            border: 1px solid #000;
            padding: 6px;
        }
        th {
            background: #eee;
            text-align: center;
        }
    </style>
</head>
<body>

<h2>LAPORAN REKAM MEDIS RUMAH SAKIT</h2>

<table>
<thead>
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

</tbody>
</table>

</body>
</html>
