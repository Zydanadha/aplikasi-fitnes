<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Rexfits</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body, html {
            height: 100%;
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #0f0f0f;
        }

        .bg-image {
            background: linear-gradient(rgba(0,0,0,0.78), rgba(0,0,0,0.88)),
                        url('https://images.unsplash.com/photo-1534438327276-14e5300c3a48?ixlib=rb-4.0.3&auto=format&fit=crop&w=1974&q=80') center/cover no-repeat fixed;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card {
            background: rgba(18, 18, 18, 0.95);
            backdrop-filter: blur(14px);
            border: 1px solid rgba(220,53,69,0.2);
            border-radius: 16px;
            width: 100%;
            max-width: 360px;
            padding: 2rem 1.8rem;
            box-shadow: 0 15px 45px rgba(0,0,0,0.75);
            text-align: center;
        }

        .logo-circle {
            width: 75px;
            height: 75px;
            background: #dc3545;
            border-radius: 50%;
            margin: 0 auto 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2.2rem;
            font-weight: bold;
            box-shadow: 0 6px 20px rgba(220,53,69,0.5);
        }

        .brand-name {
            color: white;
            font-size: 1.75rem;
            font-weight: 900;
            letter-spacing: 3px;
            text-transform: uppercase;
            margin-bottom: 0.4rem;
        }

        .please-login {
            color: #dc3545;
            font-size: 1.3rem;
            font-weight: bold;
            letter-spacing: 1.5px;
            margin-bottom: 1.5rem;
            text-transform: uppercase;
        }

        .form-label {
            color: #ccc;
            font-weight: 500;
            text-align: left;
            display: block;
            margin-bottom: 0.4rem;
            font-size: 0.9rem;
        }

        .form-control {
            background: rgba(255,255,255,0.08) !important;
            border: 1px solid rgba(220,53,69,0.3) !important;
            color: white !important;
            border-radius: 8px;
            padding: 0.75rem 1rem;
            font-size: 1rem;
        }

        .form-control:focus {
            border-color: #dc3545 !important;
            box-shadow: 0 0 0 0.25rem rgba(220,53,69,0.25) !important;
            background: rgba(255,255,255,0.12) !important;
        }

        /* FIX AUTOFILL CHROME */
        .form-control:-webkit-autofill,
        .form-control:-webkit-autofill:hover,
        .form-control:-webkit-autofill:focus,
        .form-control:-webkit-autofill:active {
            -webkit-text-fill-color: white !important;
            -webkit-box-shadow: 0 0 0 30px rgba(255,255,255,0.08) inset !important;
            transition: background-color 5000s ease-in-out 0s;
        }

        .form-control::placeholder {
            color: rgba(255,255,255,0.5);
        }

        .btn-login {
            background: #dc3545;
            border: none;
            color: white;
            font-weight: bold;
            font-size: 1.05rem;
            padding: 0.85rem;
            border-radius: 50px;
            width: 100%;
            margin-top: 1.2rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn-login:hover {
            background: #c82333;
            transform: translateY(-2px);
        }

        .forgot-link {
            color: #ffccd5;
            font-size: 0.9rem;
            text-decoration: none;
            display: block;
            margin-top: 0.8rem;
        }

        .register-text {
            color: #aaa;
            margin-top: 1.5rem;
            font-size: 0.92rem;
        }

        .register-link {
            color: #dc3545;
            font-weight: bold;
            text-decoration: none;
        }
    </style>
</head>
<body>

    <div class="bg-image">
        <div class="login-card">
            <div class="logo-circle">RF</div>
            <h2 class="brand-name">REXFITS</h2>
            <h3 class="please-login">PLEASE LOG IN</h3>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?= session()->getFlashdata('error') ?>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('login') ?>" method="post" autocomplete="off">
                <?= csrf_field() ?>

                <div class="mb-3">
                    <label for="email" class="form-label">Email Address</label>
                    <input type="email" 
                           class="form-control" 
                           id="email" 
                           name="email" 
                           value="<?= old('email') ?>" 
                           placeholder="user@example.com" 
                           required 
                           autofocus>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" 
                           class="form-control" 
                           id="password" 
                           name="password" 
                           placeholder="••••••••••" 
                           required>
                    <a href="#" class="forgot-link">Forgot your password?</a>
                </div>

                <button type="submit" class="btn btn-login">
                    LOGIN
                </button>
            </form>

            <div class="register-text">
                Don't have an account? 
                <a href="<?= base_url('register') ?>" class="register-link">
                    Register Now
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>