<?php

namespace Config;

// ... kode default lainnya

$routes->get('/', 'Auth::login'); // Redirect home ke login

// Route Auth
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::login');
$routes->get('register', 'Auth::register');
$routes->post('register', 'Auth::register');
$routes->get('logout', 'Auth::logout');

// ==================== ADMIN ROUTES ====================
$routes->group('admin', ['filter' => 'role:admin'], static function ($routes) {

    $routes->get('dashboard', 'Admin\Dashboard::index');

    // Data Member
    $routes->group('members', static function ($routes) {
        $routes->get('/',           'Admin\Dashboard::memberList');
        $routes->get('new',         'Admin\Dashboard::memberNew');
        $routes->post('create',     'Admin\Dashboard::memberCreate');
        $routes->get('(:num)/edit', 'Admin\Dashboard::memberEdit/$1');
        $routes->post('(:num)/update','Admin\Dashboard::memberUpdate/$1');
        
    });
    

    // ===================== SUPLEMEN =====================
    $routes->group('suplemen', static function ($routes) {
        $routes->get('/',            'Admin\Dashboard::suplemenList');
        $routes->get('new',          'Admin\Dashboard::suplemenNew');
        $routes->post('create',      'Admin\Dashboard::suplemenCreate');
        
        $routes->get('(:num)/edit',  'Admin\Dashboard::suplemenEdit/$1');
        $routes->post('(:num)/update','Admin\Dashboard::suplemenUpdate/$1');
        
        // Delete (lebih baik pakai POST untuk keamanan)
        $routes->get('(:num)/delete', 'Admin\Dashboard::suplemenDelete/$1');   // sementara GET dulu
        // Atau lebih baik:
        // $routes->post('(:num)/delete', 'Admin\Dashboard::suplemenDelete/$1');
    });

    // Paket Membership
    $routes->group('packages', static function ($routes) {
        $routes->get('/',            'Admin\Dashboard::packageList');
        $routes->get('new',          'Admin\Dashboard::packageNew');
        $routes->post('create',      'Admin\Dashboard::packageCreate');
        $routes->get('(:num)/edit',  'Admin\Dashboard::packageEdit/$1');
        $routes->post('(:num)/update','Admin\Dashboard::packageUpdate/$1');
        $routes->post('(:num)/delete','Admin\Dashboard::packageDelete/$1');
    });

    // Users & Transactions (bisa kamu sesuaikan)
    $routes->group('users', static function ($routes) {
        $routes->get('/',           'Admin\Dashboard::userList');
        $routes->get('new',         'Admin\Dashboard::userNew');
        $routes->post('create',     'Admin\Dashboard::userCreate');
        $routes->get('(:num)/edit', 'Admin\Dashboard::userEdit/$1');
        $routes->post('(:num)/update','Admin\Dashboard::userUpdate/$1');
    });

    $routes->group('transactions', static function ($routes) {
        $routes->get('/',      'Admin\Dashboard::transactionList');
        $routes->get('(:num)', 'Admin\Dashboard::transactionDetail/$1');
    });
// === SETTINGS / PROFILE ADMIN ===
$routes->get('settings', 'Admin\Dashboard::settings');           // lowercase
$routes->post('settings/update', 'Admin\Dashboard::settingsUpdate');
});

// ==================== KASIR ROUTES ====================
$routes->group('kasir', ['filter' => 'role:kasir'], static function ($routes) {
    
    $routes->get('/',         'Kasir\Dashboard::home');
    $routes->get('home',      'Kasir\Dashboard::home');
    $routes->get('dashboard', 'Kasir\Dashboard::index');
    $routes->get('history',   'Kasir\Dashboard::history');

    // === MEMBER ROUTES (Group yang benar) ===
    $routes->group('member', static function ($routes) {
        $routes->get('/',            'Kasir\Dashboard::member');           // List Member
        $routes->get('new',          'Kasir\Dashboard::memberNew');        // Form Tambah
        $routes->post('create',      'Kasir\Dashboard::memberCreate');     // Simpan Tambah
        
        $routes->get('(:num)/edit',  'Kasir\Dashboard::memberEdit/$1');    // EDIT
        $routes->post('(:num)/update','Kasir\Dashboard::memberUpdate/$1'); // UPDATE
        
        $routes->post('(:num)/delete','Kasir\Dashboard::memberDelete/$1'); // DELETE
    });

    // Proses Bayar
    $routes->post('proses_bayar', 'Kasir\Dashboard::prosesBayar');
    $routes->get('success',       'Kasir\Dashboard::success');
});

// ==================== OWNER ROUTES ====================
$routes->group('owner', ['filter' => 'role:owner'], static function ($routes) {
    $routes->get('dashboard', 'Owner\Dashboard::index');
    
    // Laporan
    $routes->get('laporan/pendapatan', 'Owner\Dashboard::laporanPendapatan');
    $routes->get('laporan/membership', 'Owner\Dashboard::laporanMembership');
    $routes->get('laporan/suplemen',   'Owner\Dashboard::laporanSuplemen');
    
    // Log & Profil
    $routes->get('log/aktifitas', 'Owner\Dashboard::logAktifitas');
    $routes->get('profil',        'Owner\Dashboard::profil');
    $routes->get('log/aktifitas', 'Owner\Dashboard::logAktifitas');
});
$routes->get('log/aktifitas', 'Owner\Dashboard::logAktifitas');
// Unauthorized
$routes->get('unauthorized', 'Auth::unauthorized');