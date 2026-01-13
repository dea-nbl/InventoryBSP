<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/property', 'Property::index');
$routes->get('/property/(:segment)', 'Property::detail/$1');

$routes->group('karyawan', function ($routes) {
    $routes->get('/', 'Karyawan::index');
    $routes->get('list', 'Karyawan::list');
    $routes->get('create', 'Karyawan::create');
    $routes->post('store', 'Karyawan::store');
    $routes->get('edit/(:num)', 'Karyawan::edit/$1');
    $routes->post('update', 'Karyawan::update');
    $routes->get('delete/(:num)', 'Karyawan::delete/$1');
});


$routes->group('lokasi', function ($routes) {
    $routes->get('/', 'Lokasi::index');
    $routes->get('list', 'Lokasi::list');
    $routes->get('create', 'Lokasi::create');
    $routes->post('store', 'Lokasi::store');
    $routes->get('edit/(:num)', 'Lokasi::edit/$1');
    $routes->post('update', 'Lokasi::update');
    $routes->get('delete/(:num)', 'Lokasi::delete/$1');
});

$routes->group('departemen', function ($routes) {
    $routes->get('/', 'Departemen::index');
    $routes->get('list', 'Departemen::list');
    $routes->get('create', 'Departemen::create');
    $routes->post('store', 'Departemen::store');
    $routes->get('edit/(:num)', 'Departemen::edit/$1');
    $routes->post('update', 'Departemen::update');
    $routes->get('delete/(:num)', 'Departemen::delete/$1');
});


