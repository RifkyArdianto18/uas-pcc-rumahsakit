<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Login | Rumah Sakit</title>

    <link href="<?= base_url('assets/vendor/fontawesome-free/css/all.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/css/sb-admin-2.min.css') ?>" rel="stylesheet">
</head>

<body class="bg-gradient-primary">

<div class="container">

    <div class="row justify-content-center">
        <div class="col-xl-4 col-lg-5 col-md-6">

            <div class="card shadow-lg my-5">
                <div class="card-body p-4">

                    <div class="text-center">
                        <h1 class="h4 text-gray-900 mb-4">LOGIN</h1>
                    </div>

                    <?php if ($this->session->flashdata('error')): ?>
                        <div class="alert alert-danger">
                            <?= $this->session->flashdata('error') ?>
                        </div>
                    <?php endif; ?>

                    <form method="post" action="<?= site_url('auth/login') ?>">
                        <div class="form-group">
                            <input type="text"
                                   class="form-control"
                                   name="username"
                                   placeholder="Username"
                                   required>
                        </div>

                        <div class="form-group">
                            <input type="password"
                                   class="form-control"
                                   name="password"
                                   placeholder="Password"
                                   required>
                        </div>

                        <button class="btn btn-primary btn-block">
                            Login
                        </button>
                    </form>

                </div>
            </div>

        </div>
    </div>

</div>

</body>
</html>
