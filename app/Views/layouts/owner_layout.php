<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'REXFITS - Owner') ?></title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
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
            width: 260px;
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            background: var(--navy);
            color: white;
            z-index: 1000;
        }
        .sidebar .logo {
            font-size: 1.8rem;
            font-weight: 700;
            padding: 25px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .nav-link {
            color: #CBD5E1;
            padding: 15px 25px;
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }
        .nav-link:hover {
            background: rgba(255,255,255,0.1);
            color: white;
        }
        .nav-link.active {
            background: #EF4444;
            color: white;
            font-weight: 500;
        }
        .main-content {
            margin-left: 260px;
            min-height: 100vh;
            padding: 25px;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="logo text-white">REXFITS</div>
    
    <a href="<?= base_url('owner/dashboard') ?>" class="nav-link <?= uri_string() === 'owner/dashboard' ? 'active' : '' ?>">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>
    <a href="<?= base_url('owner/laporan/pendapatan') ?>" class="nav-link <?= uri_string() === 'owner/laporan/pendapatan' ? 'active' : '' ?>">
        <i class="bi bi-graph-up"></i> Laporan Pendapatan
    </a>
    <a href="<?= base_url('owner/laporan/membership') ?>" class="nav-link <?= uri_string() === 'owner/laporan/membership' ? 'active' : '' ?>">
        <i class="bi bi-people"></i> Laporan Membership
    </a>
    <a href="<?= base_url('owner/laporan/suplemen') ?>" class="nav-link <?= uri_string() === 'owner/laporan/suplemen' ? 'active' : '' ?>">
        <i class="bi bi-box-seam"></i> Laporan Suplemen
    </a>
    <a href="<?= base_url('owner/log/aktifitas') ?>" class="nav-link <?= uri_string() === 'owner/log/aktifitas' ? 'active' : '' ?>">
        <i class="bi bi-clock-history"></i> Log Aktivitas
    </a>
    <a href="<?= base_url('owner/profil') ?>" class="nav-link <?= uri_string() === 'owner/profil' ? 'active' : '' ?>">
        <i class="bi bi-gear"></i> Pengaturan Profil
    </a>

    <div class="mt-auto p-4">
        <a href="<?= base_url('logout') ?>" class="nav-link text-danger" onclick="return confirm('Yakin ingin logout?')">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </div>
</div>

<div class="main-content">
    <div class="container-fluid">
        <?= $this->renderSection('content') ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>