<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'FitAdmin') ?></title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    
    <style>
        .sidebar {
            width: 260px;
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            background: #1B4332;           /* Hijau Gym Sehat */
            color: white;
            overflow-y: auto;
            z-index: 1000;
        }
        .main-content {
            margin-left: 260px;
            min-height: 100vh;
            padding: 20px;
            background: #f8f9fa;
        }
        .nav-link {
            color: #b7d4c4;
            padding: 12px 20px;
            display: block;
            font-size: 1rem;
        }
        .nav-link:hover, .nav-link.active {
            background: #2d6b4f;
            color: white;
        }
        .logo-text {
            color: #a8e6cf;
            font-weight: 600;
        }
        .profile-section {
            margin-top: auto;
            background: rgba(0, 0, 0, 0.25);
            padding: 20px 15px;
            border-top: 1px solid #2d6b4f;
        }
        .profile-img {
            width: 55px;
            height: 55px;
            object-fit: cover;
            border: 3px solid #a8e6cf;
            box-shadow: 0 3px 10px rgba(0,0,0,0.3);
        }
        .logout-link {
            color: #ff8787 !important;
            font-weight: 500;
            padding: 12px 20px;
            display: block;
        }
        .logout-link:hover {
            background: #343a40;
            color: #ff6b6b !important;
        }
    </style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar d-flex flex-column">
    <div class="p-4 text-center border-bottom border-dark">
        <h4 class="mb-0 logo-text"><i class="bi bi-dumbbell"></i> FitAdmin</h4>
    </div>
    
    <div class="mt-3 flex-grow-1">
        <a href="<?= base_url('admin/dashboard') ?>" class="nav-link <?= uri_string() === 'admin/dashboard' ? 'active' : '' ?>">
            <i class="bi bi-house-door me-2"></i> Dashboard
        </a>
        <a href="<?= base_url('admin/members') ?>" class="nav-link <?= uri_string() === 'admin/members' ? 'active' : '' ?>">
            <i class="bi bi-people me-2"></i> Members
        </a>
        <a href="<?= base_url('admin/suplemen') ?>" class="nav-link <?= uri_string() === 'admin/suplemen' ? 'active' : '' ?>">
            <i class="bi bi-box-seam me-2"></i> Products
        </a>
        <a href="<?= base_url('admin/packages') ?>" class="nav-link <?= uri_string() === 'admin/packages' ? 'active' : '' ?>">
            <i class="bi bi-tag me-2"></i> Paket Membership
        </a>
        <a href="<?= base_url('admin/users') ?>" class="nav-link <?= uri_string() === 'admin/users' ? 'active' : '' ?>">
            <i class="bi bi-person-badge me-2"></i> Users
        </a>
        <a href="<?= base_url('admin/transactions') ?>" class="nav-link <?= uri_string() === 'admin/transactions' ? 'active' : '' ?>">
            <i class="bi bi-receipt me-2"></i> Transactions
        </a>
        <a href="<?= base_url('admin/settings') ?>" class="nav-link <?= uri_string() === 'admin/settings' ? 'active' : '' ?>">
            <i class="bi bi-gear me-2"></i> Settings
        </a>
        <a href="<?= base_url('admin/activitas') ?>" class="nav-link <?= uri_string() === 'admin/activitas' ? 'active' : '' ?>">
            <i class="bi bi-clock-history me-2"></i> Log Aktivitas
        </a>
    </div>

    <!-- PROFILE SECTION -->
    <div class="profile-section">
        <div class="d-flex align-items-center gap-3 px-3 py-2">
            <?php 
            $photo = session()->get('photo') ? 'uploads/profile/' . session()->get('photo') : 'uploads/profile/default.jpg';
            ?>
            <img src="<?= base_url($photo) ?>" 
                 class="rounded-circle profile-img" alt="Profile">
            
            <div class="flex-grow-1">
                <strong class="d-block text-white fs-6"><?= esc(session()->get('username') ?? 'Admin') ?></strong>
                <small class="text-light"><?= esc(ucfirst(session()->get('role') ?? 'Admin')) ?></small>
            </div>
        </div>
        
        <a href="<?= base_url('logout') ?>" class="logout-link" onclick="return confirm('Yakin ingin logout?')">
            <i class="bi bi-box-arrow-right me-2"></i> Logout
        </a>
    </div>
</div>

<!-- MAIN CONTENT -->
<div class="main-content">
    <div class="container-fluid">
        <?= $this->renderSection('content') ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>