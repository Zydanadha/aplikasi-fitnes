<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - Rexfits</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body, html {
            height: 100%;
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #0f0f0f;
        }

        .bg-image {
            background: linear-gradient(rgba(0,0,0,0.75), rgba(0,0,0,0.85)),
                        url('https://images.unsplash.com/photo-1534438327276-14e5300c3a48?ixlib=rb-4.0.3&auto=format&fit=crop&w=1974&q=80') center/cover no-repeat fixed;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .register-card {
            background: rgba(20, 20, 20, 0.92);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(220, 53, 69, 0.25);
            border-radius: 16px;
            width: 100%;
            max-width: 400px; /* dikecilkan agar lebih ramping */
            padding: 2rem 1.8rem; /* padding atas-bawah dikurangi */
            box-shadow: 0 20px 50px rgba(0,0,0,0.8);
            text-align: center;
        }

        .logo-circle {
            width: 70px; /* logo lebih kecil */
            height: 70px;
            background: #dc3545;
            border-radius: 50%;
            margin: 0 auto 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2rem;
            font-weight: bold;
            box-shadow: 0 8px 25px rgba(220,53,69,0.4);
        }

        .brand-name {
            color: white;
            font-size: 1.7rem;
            font-weight: 900;
            letter-spacing: 2.5px;
            text-transform: uppercase;
            margin-bottom: 0.4rem;
        }

        .please-register {
            color: #dc3545;
            font-size: 1.3rem;
            font-weight: bold;
            letter-spacing: 1.2px;
            margin-bottom: 1.5rem; /* dikurangi jarak */
            text-transform: uppercase;
        }

        .form-label {
            color: #ccc;
            font-weight: 500;
            text-align: left;
            display: block;
            margin-bottom: 0.4rem;
            font-size: 0.95rem;
        }

        .form-control, .form-select {
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(220,53,69,0.3);
            color: white;
            border-radius: 8px;
            padding: 0.65rem 1rem; /* field lebih pendek */
            font-size: 0.95rem;
        }

        .form-control:focus, .form-select:focus {
            border-color: #dc3545;
            box-shadow: 0 0 0 0.2rem rgba(220,53,69,0.25);
            background: rgba(255,255,255,0.1);
        }

        .form-control::placeholder {
            color: rgba(255,255,255,0.4);
        }

        .btn-register {
            background: #dc3545;
            border: none;
            color: white;
            font-weight: bold;
            font-size: 1rem;
            padding: 0.8rem;
            border-radius: 50px;
            width: 100%;
            margin-top: 1.2rem; /* lebih dekat ke field */
            transition: all 0.3s;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn-register:hover {
            background: #c82333;
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(220,53,69,0.5);
        }

        .login-text {
            color: #aaa;
            margin-top: 1.2rem; /* dikurangi jarak bawah */
            font-size: 0.9rem;
        }

        .login-link {
            color: #dc3545;
            font-weight: bold;
            text-decoration: none;
        }

        .login-link:hover {
            color: #ff6b7d;
            text-decoration: underline;
        }

        .form-text {
            color: #999;
            font-size: 0.8rem;
            margin-top: 0.2rem;
        }

        @media (max-width: 576px) {
            .register-card {
                padding: 1.8rem 1.3rem;
                max-width: 90%;
            }
            .brand-name {
                font-size: 1.5rem;
            }
            .please-register {
                font-size: 1.1rem;
            }
        }
    </style>
</head>
<body>

    <div class="bg-image">
        <div class="register-card">
            <div class="logo-circle">RF</div>
            <h2 class="brand-name">REXFITS</h2>
            <h3 class="please-register">PLEASE REGISTER</h3>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?= session()->getFlashdata('error') ?>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?= session()->getFlashdata('success') ?>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger">
                    <?php foreach (session()->getFlashdata('errors') as $error): ?>
                        <p class="mb-1"><?= esc($error) ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('register') ?>" method="post" autocomplete="off">
                <?= csrf_field() ?>

                <div class="mb-3"> <!-- margin dibuat lebih kecil -->
                    <label for="username" class="form-label">Username</label>
                    <input type="text" 
                           class="form-control" 
                           id="username" 
                           name="username" 
                           value="<?= old('username') ?>" 
                           placeholder="Masukkan username" 
                           required 
                           autofocus>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email Address</label>
                    <input type="email" 
                           class="form-control" 
                           id="email" 
                           name="email" 
                           value="<?= old('email') ?>" 
                           placeholder="user@example.com" 
                           required>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" 
                           class="form-control" 
                           id="password" 
                           name="password" 
                           placeholder="Minimal 6 karakter" 
                           required>
                    <div class="form-text">Password minimal 6 karakter</div>
                </div>

                <div class="mb-3">
                    <label for="role" class="form-label">Role</label>
                    <select class="form-select" id="role" name="role" required>
                        <option value="" disabled <?= old('role') ? '' : 'selected' ?>>Pilih role</option>
                        <option value="owner"  <?= old('role') === 'owner'  ? 'selected' : '' ?>>Owner</option>
                        <option value="kasir"  <?= old('role') === 'kasir'  ? 'selected' : '' ?>>Kasir</option>
                        <option value="admin"  <?= old('role') === 'admin'  ? 'selected' : '' ?>>Admin</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-register">
                    REGISTER
                </button>
            </form>

            <div class="login-text">
                Sudah punya akun? 
                <a href="<?= base_url('login') ?>" class="login-link">
                    Login Now
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>