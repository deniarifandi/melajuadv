<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('sitemap.xml', 'Home::sitemap');
$routes->get('pemesanan', 'Pemesanan::index');
$routes->post('pemesanan', 'Pemesanan::submit');
$routes->get('artikel', 'Artikel::index');
$routes->get('artikel/(:segment)', 'Artikel::show/$1');
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::login');
$routes->get('logout', 'Auth::logout');

$routes->group('admin', ['filter' => 'adminauth'], static function (RouteCollection $routes): void {
    $routes->get('/', 'Admin::index');

    // Paket tarif
    $routes->get('tarif', 'Admin\Tarif::index');
    $routes->get('tarif/new', 'Admin\Tarif::new');
    $routes->post('tarif', 'Admin\Tarif::create');
    $routes->get('tarif/(:num)/edit', 'Admin\Tarif::edit/$1');
    $routes->post('tarif/(:num)', 'Admin\Tarif::update/$1');
    $routes->post('tarif/(:num)/delete', 'Admin\Tarif::delete/$1');

    // Galeri
    $routes->get('galeri', 'Admin\Galeri::index');
    $routes->get('galeri/new', 'Admin\Galeri::new');
    $routes->post('galeri', 'Admin\Galeri::create');
    $routes->get('galeri/(:num)/edit', 'Admin\Galeri::edit/$1');
    $routes->post('galeri/(:num)', 'Admin\Galeri::update/$1');
    $routes->post('galeri/(:num)/delete', 'Admin\Galeri::delete/$1');

    // Ulasan
    $routes->get('ulasan', 'Admin\Ulasan::index');
    $routes->get('ulasan/new', 'Admin\Ulasan::new');
    $routes->post('ulasan', 'Admin\Ulasan::create');
    $routes->get('ulasan/(:num)/edit', 'Admin\Ulasan::edit/$1');
    $routes->post('ulasan/(:num)', 'Admin\Ulasan::update/$1');
    $routes->post('ulasan/(:num)/delete', 'Admin\Ulasan::delete/$1');

    // Formulir pemesanan
    $routes->get('pemesanan', 'Admin\Pemesanan::index');

    // Artikel
    $routes->get('artikel', 'Admin\Artikel::index');
    $routes->get('artikel/new', 'Admin\Artikel::new');
    $routes->post('artikel', 'Admin\Artikel::create');
    $routes->get('artikel/(:num)/edit', 'Admin\Artikel::edit/$1');
    $routes->post('artikel/(:num)', 'Admin\Artikel::update/$1');
    $routes->post('artikel/(:num)/delete', 'Admin\Artikel::delete/$1');

    // Update aplikasi (git pull + migrate)
    $routes->get('update', 'Admin\Update::index');
    $routes->post('update/run', 'Admin\Update::run');
});
