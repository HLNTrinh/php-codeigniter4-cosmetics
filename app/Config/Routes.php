<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// ---------- Trang khách hàng ----------
$routes->get('/', 'Home::index');                                  // index.php
$routes->get('products', 'Products::index');                        // products.php
$routes->get('product-detail/(:num)', 'Products::detail/$1');       // product-detail.php
$routes->get('cart', 'Cart::index');                                // cart.php
$routes->get('checkout', 'Checkout::index');                        // checkout.php
$routes->get('order-success', 'Checkout::success');                 // order-success.php
$routes->get('login', 'Auth::login');                               // login.php
$routes->get('register', 'Auth::register');                         // register.php
$routes->get('logout', 'Auth::logout');                             // logout.php
$routes->post('login', 'Auth::attemptLogin');
$routes->post('register', 'Auth::attemptRegister');
$routes->post('cart/add', 'Cart::add');
$routes->post('cart/update', 'Cart::update');
$routes->post('cart/remove', 'Cart::remove');
$routes->post('cart/clear', 'Cart::clear');
$routes->post('cart/buy-now', 'Cart::buyNow');

// ---------- API (trả JSON) ----------
$routes->group('api', ['namespace' => 'App\Controllers\Api'], static function ($routes) {
    $routes->get('products', 'Products::index');                    // products-api.php
});

// ---------- Trang quản trị ----------
$routes->group('admin', ['namespace' => 'App\Controllers\Admin', 'filter' => 'admin'], static function ($routes) {
    $routes->get('/', 'Dashboard::index');
});
