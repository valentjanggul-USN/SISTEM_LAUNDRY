<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Auth::index');
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attemptLogin');
$routes->get('setup', 'Auth::setup');
$routes->post('setup', 'Auth::createAdmin');
$routes->post('logout', 'Auth::logout');

$routes->group('', ['filter' => 'auth'], static function (RouteCollection $routes): void {
    $routes->get('dashboard', 'Dashboard::index');

    $routes->get('master/(:segment)', 'MasterData::index/$1');
    $routes->post('master/(:segment)/store', 'MasterData::store/$1');
    $routes->get('master/(:segment)/edit/(:segment)', 'MasterData::edit/$1/$2');
    $routes->post('master/(:segment)/update/(:segment)', 'MasterData::update/$1/$2');
    $routes->post('master/(:segment)/delete/(:segment)', 'MasterData::delete/$1/$2');

    $routes->get('transaksi', 'Transactions::index');
    $routes->get('transaksi/tambah', 'Transactions::create');
    $routes->post('transaksi/simpan', 'Transactions::store');
    $routes->get('transaksi/(:segment)/cetak', 'Transactions::receipt/$1');
    $routes->get('transaksi/(:segment)', 'Transactions::show/$1');

    $routes->get('laporan', 'Reports::index');
});
