<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
// Route default (halaman beranda)
$routes->get('/', 'Beranda::index');
// Route halaman tentang
$routes->get('tentang', 'Beranda::tentang');
// Route dengan parameter numerik



$routes->get('/akademik', 'Akademik::waktu');
$routes->get('galeri', 'Galeri::index');

$routes->get('demo', 'Demo::index');
$routes->get('profil', 'Profil::index');
