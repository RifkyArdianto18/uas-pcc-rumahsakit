<div id="content-wrapper" class="d-flex flex-column">
<div id="content">

<?php $this->load->view('layouts/topbar'); ?>

<div class="container-fluid">
<h1 class="h3 mb-4 text-gray-800">Jadwal Dokter</h1>

<form method="get" class="mb-4">
    <label>Pilih Poli</label>
    <select name="poli_id" class="form-control" onchange="this.form.submit()">
        <option value="">-- Pilih Poli --</option>
        <?php foreach ($poli as $p): ?>
            <option value="<?= $p->poli_id ?>"
                <?= $this->input->get('poli_id') == $p->poli_id ? 'selected' : '' ?>>
                <?= $p->nama_poli ?>
            </option>
        <?php endforeach; ?>
    </select>
</form>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>No</th>
            <th>Dokter</th>
            <th>Poli</th>
            <th>Hari</th>
            <th>Jam Praktik</th>
        </tr>
    </thead>
    <tbody>
    <?php if (empty($jadwal)): ?>
        <tr>
            <td colspan="5" class="text-center text-muted">
                Silakan pilih poli untuk melihat jadwal dokter
            </td>
        </tr>
    <?php else: ?>
        <?php $no=1; foreach ($jadwal as $j): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $j->nama_dokter ?></td>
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
