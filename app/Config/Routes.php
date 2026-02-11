<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('register', 'Auth::register');
$routes->post('register', 'Auth::registerPost');

$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::loginPost');

$routes->get('logout', 'Auth::logout');

$routes->get('verify-otp', 'Auth::verifyOtpForm');
$routes->post('verify-otp', 'Auth::verifyOtp');



$routes->group('vendor', ['filter' => 'role:2'], function($routes) {

    $routes->get('dashboard', 'Vendor\Dashboard::index');

    $routes->get('products', 'Vendor\Product::index');
    $routes->get('products/create', 'Vendor\Product::create');
    $routes->post('products/store', 'Vendor\Product::store');
    $routes->get('withdrawals', 'Vendor\Withdrawal::index');
    $routes->post('withdrawals/request', 'Vendor\Withdrawal::request');
    $routes->get('orders', 'Vendor\Order::index');
    
    $routes->get('profile', 'Vendor\Profile::index');
    $routes->post('profile/update', 'Vendor\Profile::update');

});


$routes->group('admin', ['filter' => 'role:1'], function($routes) {

    $routes->get('dashboard', 'Admin\Dashboard::index');

    $routes->get('categories', 'Admin\Category::index');
    $routes->get('categories/create', 'Admin\Category::create');
    $routes->post('categories/store', 'Admin\Category::store');
    $routes->get('categories/delete/(:num)', 'Admin\Category::delete/$1');

    $routes->get('products', 'Admin\Product::index');
    $routes->get('products/approve/(:num)', 'Admin\Product::approve/$1');

    $routes->get('vendors', 'Admin\Vendor::index');
    $routes->get('vendors/show/(:num)', 'Admin\Vendor::show/$1');
    $routes->get('vendors/approve/(:num)', 'Admin\Vendor::approve/$1');

    $routes->get('admin/orders', 'Admin\Order::index');
    $routes->get('admin/orders/update/(:num)/(:any)', 'Admin\Order::updateStatus/$1/$2');

    $routes->get('customers', 'Admin\Customer::index');
    $routes->get('customers/show/(:num)', 'Admin\Customer::show/$1');

});


$routes->get('vendor/register', 'Auth::vendorRegister');
$routes->post('vendor/register', 'Auth::vendorRegisterPost');

$routes->get('cart', 'Cart::index');
$routes->post('cart/add/(:num)', 'Cart::add/$1');
$routes->post('cart/update/(:num)', 'Cart::update/$1');
$routes->get('cart/remove/(:num)', 'Cart::remove/$1');

$routes->get('checkout', 'Checkout::index');
$routes->post('checkout/place', 'Checkout::placeOrder');

$routes->get('orders', 'Checkout::orders');

$routes->get('orders/orders', 'Checkout::orders'); // Legacy/Fallback if needed
$routes->get('orders/(:num)', 'Checkout::orderDetails/$1');
$routes->get('debug/schema', 'Debug::schema');
$routes->get('debug/update_schema', 'Debug::updateSchema');
$routes->get('checkout/verify/(:num)/(:any)/(:any)', 'Checkout::verify/$1/$2/$3');

$routes->get('customer/profile', 'Customer\Profile::index');
$routes->post('customer/profile/update', 'Customer\Profile::update');

$routes->get('product/(:num)', 'Home::product/$1');

$routes->get('google/login', 'Auth::googleLogin');
$routes->get('google/callback', 'Auth::googleCallback');

