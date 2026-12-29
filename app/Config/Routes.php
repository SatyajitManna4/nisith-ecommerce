<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Products::index');

// Authentication
$routes->get('register', 'Auth::register');
$routes->post('register', 'Auth::store');

$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::verify');

$routes->post('logout', 'Auth::logout');

// Wishlist
$routes->post('wishlist/add/(:num)', 'WishlistController::add/$1');
$routes->get('wishlist', 'WishlistController::index');
$routes->post('wishlist/remove/(:num)', 'WishlistController::remove/$1');
