<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::processLogin');
$routes->get('register', 'Auth::register');
$routes->post('register', 'Auth::processRegister');
$routes->get('logout', 'Auth::logout');

// Customer Routes
$routes->group('customer', ['filter' => 'auth:customer'], function($routes) {
    $routes->get('dashboard', 'Customer\Dashboard::index');
    $routes->get('products', 'Customer\Products::index');
    $routes->post('cart/add/(:num)', 'Customer\Cart::add/$1');
    $routes->get('cart', 'Customer\Cart::index');
    $routes->post('cart/remove/(:num)', 'Customer\Cart::remove/$1');
    $routes->post('checkout', 'Customer\Cart::checkout');
});

// Admin Routes
$routes->group('admin', ['filter' => 'auth:admin'], function($routes) {
    $routes->get('dashboard', 'Admin\Dashboard::index');
    $routes->get('products', 'Admin\Products::index');
    $routes->get('products/add', 'Admin\Products::add');
    $routes->post('products/save', 'Admin\Products::save');
    $routes->get('products/edit/(:num)', 'Admin\Products::edit/$1');
    $routes->post('products/update/(:num)', 'Admin\Products::update/$1');
    $routes->get('products/delete/(:num)', 'Admin\Products::delete/$1');
    $routes->get('customers', 'Admin\Customers::index');
});