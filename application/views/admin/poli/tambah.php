<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">Tambah Poli</h1>

    <div class="row">
        <div class="col-lg-6">

            <div class="card shadow mb-4">
                <div class="card-body">

                    <form method="post">
                        <div class="form-group">
                            <label>Nama Poli</label>
                            <input type="text"
                                   name="nama_poli"
                                   class="form-control"
                                   placeholder="Contoh: Poli Umum"
                                   required>
                        </div>

                        <button class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan
                        </button>

                        <a href="<?= site_url('admin/poli') ?>" class="btn btn-secondary">
                            Kembali
                        </a>
                    </form>

                </div>
            </div>

        </div>
    </div>

</div>
