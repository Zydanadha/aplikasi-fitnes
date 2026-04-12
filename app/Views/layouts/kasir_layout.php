<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Kasir - Fitmes') ?></title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    
    <style>
        :root {
            --navy: #1E3A5F;
        }
        body {
            background: #F5F7FA;
            color: #333;
        }
        .sidebar {
            width: 85px;
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            background: var(--navy);
            color: white;
            z-index: 1000;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding-top: 25px;
        }
        .sidebar .logo {
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 45px;
            color: white;
        }
        .sidebar .nav-link {
            width: 65px;
            height: 65px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: rgba(255,255,255,0.9);
            text-decoration: none;
            border-radius: 14px;
            margin: 6px 0;
            font-size: 0.78rem;
            transition: all 0.2s;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: rgba(255,255,255,0.18);
            color: white;
            transform: scale(1.05);
        }
        .sidebar .nav-link i {
            font-size: 1.65rem;
            margin-bottom: 5px;
        }
        .main-content {
            margin-left: 85px;
            min-height: 100vh;
            background: #F5F7FA;
            padding: 25px;
        }
        .logout-btn {
            position: absolute;
            bottom: 30px;
            width: 65px;
            height: 65px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ff6b6b;
            border-radius: 14px;
            font-size: 1.6rem;
            transition: all 0.2s;
        }
        .logout-btn:hover {
            background: rgba(255,255,255,0.12);
        }
    </style>
</head>
<body>

    <!-- SIDEBAR -->
    <div class="sidebar">
        <div class="logo mb-5">FA</div>

        <a href="<?= base_url('kasir/dashboard') ?>" class="nav-link <?= uri_string() === 'kasir/dashboard' ? 'active' : '' ?>">
            <i class="bi bi-speedometer2"></i>
            <span>Dashboard</span>
        </a>
        <a href="<?= base_url('kasir/home') ?>" class="nav-link <?= uri_string() === 'kasir/home' ? 'active' : '' ?>">
            <i class="bi bi-house-door"></i>
            <span>Home</span>
        </a>
        <a href="<?= base_url('kasir/member') ?>" class="nav-link <?= uri_string() === 'kasir/member' ? 'active' : '' ?>">
            <i class="bi bi-people"></i>
            <span>Member</span>
        </a>
        <a href="<?= base_url('kasir/history') ?>" class="nav-link <?= uri_string() === 'kasir/history' ? 'active' : '' ?>">
            <i class="bi bi-clock-history"></i>
            <span>History</span>
        </a>
        <a href="<?= base_url('kasir/settings') ?>" class="nav-link <?= uri_string() === 'kasir/settings' ? 'active' : '' ?>">
            <i class="bi bi-gear"></i>
            <span>Settings</span>
        </a>

        <a href="<?= base_url('logout') ?>" class="logout-btn" onclick="return confirm('Yakin ingin logout?')">
            <i class="bi bi-box-arrow-right"></i>
        </a>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main-content">
        <div class="container-fluid">
            <?= $this->renderSection('content') ?>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Script khusus dari setiap view -->
    <?= $this->renderSection('scripts') ?>

</body>
</html>