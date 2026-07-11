<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// -----------------------------------------------------------------
// AUTH - login / logout (tidak perlu login untuk mengakses ini)
// -----------------------------------------------------------------
$routes->get('/', 'Auth::login');
$routes->get('/login', 'Auth::login');
$routes->post('/login/proses', 'Auth::authenticate');
$routes->get('/logout', 'Auth::logout');

// -----------------------------------------------------------------
// ROUTING MANUAL - MODUL BUKU (wajib login, dilindungi filter "auth")
// -----------------------------------------------------------------
$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->get('/buku', 'Buku::index');                     // tampil semua data buku
    $routes->get('/buku/tambah', 'Buku::create');              // tampil form tambah
    $routes->post('/buku/simpan', 'Buku::store');               // proses simpan data baru
    $routes->get('/buku/edit/(:num)', 'Buku::edit/$1');         // tampil form edit
    $routes->post('/buku/update/(:num)', 'Buku::update/$1');    // proses update data
    $routes->get('/buku/hapus/(:num)', 'Buku::delete/$1');      // proses hapus data
});
