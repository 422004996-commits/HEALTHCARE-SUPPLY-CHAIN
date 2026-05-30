<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'Auth::login');

$routes->get('/login', 'Auth::login');

$routes->post('/login', 'Auth::checkLogin');

$routes->get('/logout', 'Auth::logout');

$routes->get('/unauthorized', 'Auth::unauthorized');

$routes->group('', ['filter' => 'auth'], function ($routes) {

    $routes->get('/dashboard', 'Dashboard::index');

    /* Healthcare Supply Chain Management */

    // ADMIN ONLY

    $routes->group('', ['filter' => 'admin'], function ($routes) {

        /* User Management */

        $routes->get('/users', 'Users::index');

        $routes->post('/users/store', 'Users::store');

        $routes->post('/users/update/(:num)', 'Users::update/$1');

        $routes->get('/users/delete/(:num)', 'Users::delete/$1');

    });

    /* Medical Supplies Access / Admin and Staff */

    $routes->get('/medical_supplies', 'Medical Supplies::index');

    $routes->get('/medical_supplies/view/(:num)', 'Medical Supplies::view/$1');

    $routes->post('/medical_supplies/store', 'Medical Supplies::store');

    $routes->post('/medical_supplies/update/(:num)', 'Medical Supplies::update/$1');

    $routes->get('/medical_supplies/delete/(:num)', 'Medical Supplies::delete/$1');

});

/* API Routes */

$routes->group('api', function ($routes) {

    $routes->post('login', 'Api\\AuthApi::login');

    $routes->get('medical_supplies', 'Api\\SupplyApi::index');

    $routes->get('medical_supplies/(:num)', 'Api\\SupplyApi::show/$1');

    $routes->post('medical_supplies', 'Api\\SupplyApi::create');

    $routes->put('medical_supplies/(:num)', 'Api\\SupplyApi::update/$1');

    $routes->delete('medical_supplies/(:num)', 'Api\\SupplyApi::delete/$1');

});