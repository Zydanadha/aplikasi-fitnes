<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Aplikasi Fitness</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body class="bg-light">

    <div class="container">
        <div class="row justify-content-center min-vh-100 align-items-center">
            <div class="col-12 col-md-8 col-lg-6 col-xl-5">

                <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
                    <div class="card-header bg-primary text-white text-center py-4">
                        <h4 class="mb-0 fw-bold">Masuk ke Akun</h4>
                        <p class="mb-0 mt-1 small">Aplikasi Fitness</p>
                    </div>

                    <div class="card-body p-4 p-md-5">

                        <!-- Pesan error dari flashdata -->
                        <?php if (session()->getFlashdata('error')): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <?= session()->getFlashdata('error') ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>

                        <!-- Pesan sukses (jika ada) -->
                        <?php if (session()->getFlashdata('success')): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <?= session()->getFlashdata('success') ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>

                        <form action="<?= base_url('login') ?>" method="post" autocomplete="off">
                            <?= csrf_field() ?>  <!-- INI WAJIB ADA – penyebab utama login gagal -->

                            <div class="mb-4">
                                <label for="email" class="form-label fw-medium">Email</label>
                                <input type="email" 
                                       class="form-control form-control-lg rounded-3" 
                                       id="email" 
                                       name="email" 
                                       value="<?= old('email') ?>" 
                                       placeholder="contoh@email.com" 
                                       required 
                                       autofocus>
                            </div>

                            <div class="mb-4">
                                <label for="password" class="form-label fw-medium">Password</label>
                                <input type="password" 
                                       class="form-control form-control-lg rounded-3" 
                                       id="password" 
                                       name="password" 
                                       placeholder="Masukkan password" 
                                       required>
                            </div>

                            <div class="d-grid mt-5">
                                <button type="submit" class="btn btn-primary btn-lg rounded-3 fw-bold">
                                    Masuk
                                </button>
                            </div>
                        </form>

                    </div>

                    <div class="card-footer bg-white border-0 text-center py-4">
                        <p class="mb-0 text-muted">
                            Belum punya akun? 
                            <a href="<?= base_url('register') ?>" class="text-primary fw-medium text-decoration-none">
                                Daftar di sini
                            </a>
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>