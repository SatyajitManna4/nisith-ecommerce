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
$routes->get('wishlist', 'WishlistController::index');
$routes->post('wishlist/add/(:num)', 'WishlistController::toggleadd/$1');
// this for remove product from wishlist page when user in product page
$routes->post('wishlist/toggleremove/(:num)', 'WishlistController::toggleremove/$1');
// this for remove product from wishlist page when user in wishlist page
$routes->post('wishlist/remove/(:num)', 'WishlistController::remove/$1');



// Cart
$routes->get('cart', 'CartController::index');
$routes->post('cart/add/(:num)', 'CartController::add/$1');
// $routes->post('cart/remove/(:segment)', 'CartController::remove/$1');
// $routes->post('cart/update/(:segment)', 'CartController::update/$1');
