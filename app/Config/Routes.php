<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->get('/beranda', 'Home::index');

$routes->get('/tentang', 'Home::tentang');

$routes->get('/login', 'Auth::login');

$routes->post('/proses-login', 'Auth::prosesLogin');

$routes->get('/logout', 'Auth::logout');

$routes->group('mahasiswa', ['filter' => 'auth'], function ($routes) {
    $routes->get('/', 'Mahasiswa::index');
    $routes->get('create', 'Mahasiswa::create');
    $routes->post('store', 'Mahasiswa::store');
    $routes->get('edit/(:num)', 'Mahasiswa::edit/$1');
    $routes->post('update/(:num)', 'Mahasiswa::update/$1');
    $routes->post('delete/(:num)', 'Mahasiswa::delete/$1');
});

$routes->group('dosen', ['filter' => 'auth'], function ($routes) {
    $routes->get('/', 'Dosen::index');
    $routes->get('create', 'Dosen::create');
    $routes->post('store', 'Dosen::store');
    $routes->get('edit/(:num)', 'Dosen::edit/$1');
    $routes->post('update/(:num)', 'Dosen::update/$1');
    $routes->post('delete/(:num)', 'Dosen::delete/$1');
});

$routes->group('mata-kuliah', ['filter' => 'auth'], function ($routes) {
    $routes->get('/', 'Matakuliah::index');
    $routes->get('create', 'Matakuliah::create');
    $routes->post('store', 'Matakuliah::store');
    $routes->get('edit/(:num)', 'Matakuliah::edit/$1');
    $routes->post('update/(:num)', 'Matakuliah::update/$1');
    $routes->post('delete/(:num)', 'Matakuliah::delete/$1');
});
