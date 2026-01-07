<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit Poli</h1>
    </div>

    <!-- Card -->
    <div class="card shadow mb-4">
        <div class="card-body">

            <form method="post">

                <div class="form-group">
                    <label>Nama Poli</label>
                    <input type="text"
                           name="nama_poli"
                           class="form-control"
                           value="<?= $poli->nama_poli ?>"
                           required>
                </div>

                <button type="submit" class="btn btn-primary">
                    Update
                </button>

                <a href="<?= site_url('admin/poli') ?>"
                   class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>
    </div>

</div>
