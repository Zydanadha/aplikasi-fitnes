<?php

namespace Config;

// ... kode default lainnya

$routes->get('/', 'Auth::login'); // Redirect home ke login

// Route Auth (tanpa filter, karena semua bisa akses)
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::login');
$routes->get('register', 'Auth::register');
$routes->post('register', 'Auth::register');
$routes->get('logout', 'Auth::logout');

// Grup Admin dengan filter role:admin
$routes->group('admin', ['filter' => 'role:admin'], static function ($routes) {
    $routes->get('dashboard', 'Admin\Dashboard::index');
    // Tambah route lain nanti, misal: $routes->get('users', 'Admin\Users::index');
});

// Grup Kasir dengan filter role:kasir
$routes->group('kasir', ['filter' => 'role:kasir'], static function ($routes) {
    $routes->get('dashboard', 'Kasir\Dashboard::index');
    // Tambah route lain, misal: $routes->get('transaksi', 'Kasir\Transaksi::index');
});

// Grup User dengan filter role:user
$routes->group('user', ['filter' => 'role:user'], static function ($routes) {
    $routes->get('dashboard', 'User\Dashboard::index');
    // Tambah route lain, misal: $routes->get('booking', 'User\Booking::index');
});

// Route unauthorized jika akses salah
$routes->get('unauthorized', 'Auth::unauthorized');