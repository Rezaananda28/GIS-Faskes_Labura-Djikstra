<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/login', 'Auth::login');
$routes->post('/login/process', 'Auth::process');
$routes->get('/logout', 'Auth::logout');

$routes->group('', ['filter' => 'auth'], function ($routes) {

    $routes->get('/dashboard', 'Dashboard::index');

    $routes->get('/faskes', 'Faskes::index');
    $routes->post('/faskes/simpan', 'Faskes::simpan');
    $routes->post('/faskes/update/(:num)', 'Faskes::update/$1');
    $routes->get('/faskes/delete/(:num)', 'Faskes::delete/$1');
    $routes->get('/admin', 'Admin::index');
    $routes->post('/admin/simpan', 'Admin::simpan');


    $routes->post('/admin/update', 'Admin::update');

    $routes->get('/admin/delete/(:num)', 'Admin::delete/$1');
});



// ================= USER ROUTES =================
$routes->get('/', 'User::index');
$routes->get('/peta-wilayah', 'User::peta');
$routes->get('/search-faskes', 'User::searchFaskes');
$routes->get('/faskes-terdekat', 'User::faskesTerdekat');

$routes->get('/map', 'Map::index');
$routes->get('/map/faskes', 'Map::faskes');

$routes->get('import/nodes', 'Import::nodes');
$routes->post('routing/djikstra', 'Routing::djikstra');
$routes->post('/routing/nearest-node', 'RoutingController::nearestNode');
$routes->post('/routing/djikstra', 'RoutingController::djikstra');
