<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 * 
 * ===================================================================
 * ROUTING UNTUK SISTEM INFORMASI RENTAL MOBIL CI4
 * ===================================================================
 */

// ===================================================================
// ROUTES AUTH (Login/Logout) - Tidak perlu filter login
// ===================================================================
$routes->get('/auth/login', 'Auth::login');
$routes->post('/auth/proses_login', 'Auth::proses_login');
$routes->get('/auth/logout', 'Auth::logout');

// ===================================================================
// REROUTE DEFAULT KE DASHBOARD
// ===================================================================
$routes->get('/', 'Dashboard::index');

// ===================================================================
// ROUTES DASHBOARD - Butuh login
// ===================================================================
$routes->get('/dashboard', 'Dashboard::index');

// ===================================================================
// ROUTES MOBIL - CRUD
// ===================================================================
$routes->group('mobil', static function ($routes) {
    $routes->get('/', 'Mobil::index');                    // List
    $routes->get('create', 'Mobil::create');              // Form create
    $routes->post('store', 'Mobil::store');               // Proses insert
    $routes->get('edit/(:num)', 'Mobil::edit/$1');        // Form edit
    $routes->post('update/(:num)', 'Mobil::update/$1');   // Proses update
    $routes->post('delete/(:num)', 'Mobil::delete/$1');   // Proses delete
    $routes->get('tersedia', 'Mobil::getTersedia');       // Get JSON mobil tersedia
});

// ===================================================================
// ROUTES PELANGGAN - CRUD
// ===================================================================
$routes->group('pelanggan', static function ($routes) {
    $routes->get('/', 'Pelanggan::index');                // List
    $routes->get('create', 'Pelanggan::create');          // Form create
    $routes->post('store', 'Pelanggan::store');           // Proses insert
    $routes->get('edit/(:num)', 'Pelanggan::edit/$1');    // Form edit
    $routes->post('update/(:num)', 'Pelanggan::update/$1'); // Proses update
    $routes->post('delete/(:num)', 'Pelanggan::delete/$1'); // Proses delete
    $routes->get('search', 'Pelanggan::search');          // Search JSON
});

// ===================================================================
// ROUTES TRANSAKSI - Sewa, Kembali, Detail
// ===================================================================
$routes->group('transaksi', static function ($routes) {
    $routes->get('/', 'Transaksi::index');                    // List transaksi aktif
    $routes->get('sewa', 'Transaksi::sewa');                  // Form sewa
    $routes->post('proses_sewa', 'Transaksi::proses_sewa');   // Proses sewa
    $routes->get('kembali/(:num)', 'Transaksi::kembali/$1');  // Form kembali
    $routes->post('proses_kembali/(:num)', 'Transaksi::proses_kembali/$1'); // Proses kembali
    $routes->get('detail/(:num)', 'Transaksi::detail/$1');    // Lihat detail
    $routes->get('get_data/(:num)', 'Transaksi::get_data/$1'); // Get JSON
    $routes->post('hapus/(:num)', 'Transaksi::hapus/$1');     // Proses hapus
});

// ===================================================================
// ROUTES LAPORAN
// ===================================================================
$routes->group('laporan', static function ($routes) {
    $routes->get('/', 'Laporan::index');                // List laporan per bulan
    $routes->get('pdf', 'Laporan::pdf');                // Export PDF
});
