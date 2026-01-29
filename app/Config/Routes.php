<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
// $routes->get('/', 'Home::index');
// // $routes->get('/welcome', 'Home::index/$1');
// $routes->get('about', 'Home::about');
// $routes->get('download', 'Download::index');


// $routes->get('/user', 'User::index');
// $routes->post('/user/save', 'User::save');
// $routes->get('/user/list', 'User::list');

$routes->get('/', 'CafeController::index');
$routes->get('menu', 'CafeController::menu');
$routes->get('menu/search', 'MenuController::search');


$routes->group('admin', function ($routes) {
    $routes->get('/', 'AdminController::dashboard');
    // $routes->get('menu', 'AdminController::menu');
    // $routes->get('orders', 'AdminController::orders');
    // $routes->get('reports', 'AdminController::reports');
});
$routes->get('admin/menu', 'Admin\Menu::index');
$routes->post('admin/category/save', 'Admin\Menu::saveCategory');

$routes->get('admin/category/edit/(:num)', 'Admin\Menu::editCategory/$1');
$routes->post('admin/category/update/(:num)', 'Admin\Menu::updateCategory/$1');

$routes->get('admin/category/delete/(:num)', 'Admin\Menu::deleteCategory/$1');

$routes->post('admin/menu/updateCategory/(:num)', 'Admin\Menu::updateCategory/$1');
$routes->get('admin/menu/deleteCategory/(:num)', 'Admin\Menu::deleteCategory/$1');

$routes->get('menu', 'MenuController::index');
$routes->post('menu/addToCart', 'MenuController::addToCart'); // AJAX add to cart
$routes->get('menu/cart', 'MenuController::cart');            // view cart
$routes->get('menu/cart/remove/(:num)', 'MenuController::removeFromCart/$1'); // remove single item
$routes->get('menu/cart/clear', 'MenuController::clearCart'); 
$routes->post('menu/updateCart', 'MenuController::updateCart');


$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::loginPost');
$routes->get('logout', 'AuthController::logout');

$routes->get('register', 'AuthController::register');
$routes->post('register', 'AuthController::registerPost');


$routes->get('menu/checkout', 'CheckoutController::index');
$routes->post('checkout/placeOrder', 'CheckoutController::placeOrder');


$routes->group('admin', ['namespace' => 'App\Controllers\Admin'], function($routes) {
    $routes->get('', 'AdminController::index'); // admin/
    $routes->get('dashboard', 'DashboardController::index'); // admin/dashboard
 
});
$routes->get('admin/users', 'Admin\UsersController::index');
$routes->get('admin/users/profile/(:num)', 'Admin\UsersController::profile/$1');


$routes->post('menu/updateQty', 'MenuController::updateQty');
$routes->post('menu/removeItem', 'MenuController::removeItem');



// $routes->set
$routes->group('admin', function($routes){
    $routes->get('reports', 'Admin\SalesController::index'); // make reports call SalesController
});
$routes->group('admin', function ($routes) {
    $routes->get('orders', 'Admin\Orders::index');
    $routes->post('orders/updateStatus/(:num)', 'Admin\Orders::updateStatus/$1');
});

$routes->get('profile/orders', 'ProfileController::orders');

$routes->group('admin', function($routes) {
    $routes->get('promotion', 'Admin\Promotion::index');
    $routes->post('promotion/save', 'Admin\Promotion::save');
    $routes->post('promotion/update/(:num)', 'Admin\Promotion::update/$1');
    $routes->get('promotion/delete/(:num)', 'Admin\Promotion::delete/$1');
});
$routes->get('admin/admins', 'Admin\Admins::index');
$routes->post('admin/admins/save', 'Admin\Admins::save');
$routes->get('admin/admins/edit/(:num)', 'Admin\Admins::edit/$1');
$routes->post('admin/admins/update/(:num)', 'Admin\Admins::update/$1');
$routes->get('admin/admins/delete/(:num)', 'Admin\Admins::delete/$1');

$routes->get('admin/login', 'Admin\Login::index');
$routes->post('admin/login/authenticate', 'Admin\Login::authenticate');
$routes->get('admin/logout', 'Admin\Login::logout');

$routes->post('admin/changePasswordByEmail','Admin\Admins::changePasswordByEmail');
$routes->group('admin', function($routes) {
    $routes->get('holidays', 'Admin\Holidays::index');
    $routes->post('holidays/add', 'Admin\Holidays::add');
    $routes->post('holidays/delete/(:num)', 'Admin\Holidays::delete/$1');
});


$routes->post('checkout/apply-promo', 'CheckoutController::applyPromo');




$routes->get('superadmin', 'SuperAdmin::login');
$routes->post('superadmin/loginPost', 'SuperAdmin::loginPost');
$routes->get('superadmin/settings', 'SuperAdmin::settings');
$routes->post('superadmin/update', 'SuperAdmin::update');
$routes->get('superadmin/logout', 'SuperAdmin::logout');

$routes->get('admin/reports/dailySalesDetails', 'Admin\SalesController::dailySalesDetails');
$routes->get('admin/reports/weeklySalesDetails', 'Admin\SalesController::weeklySalesDetails');
$routes->get('admin/reports/topSellingDetails', 'Admin\SalesController::topSellingDetails');
$routes->get('admin/reports/topCustomersDetails', 'Admin\SalesController::topCustomersDetails');


$routes->post('menu/addPromoToCart', 'Menu::addPromoToCart');





