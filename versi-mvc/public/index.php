<?php
/**
 * Front Controller (Single Entry Point - MVC Version)
 * Benang Rupa - Pakaian & Jahit
 */

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Core/Helpers.php';

// PSR-4-style Autoloader sederhana untuk namespace App\*
spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $relativeClass = substr($class, strlen($prefix));
    $file          = DIR_APP . '/' . str_replace('\\', '/', $relativeClass) . '.php';

    if (file_exists($file)) {
        require_once $file;
    }
});

use App\Core\Router;

$router = new Router();

// ==================== RUTE PUBLIK (CUSTOMER) ====================
$router->get('/', 'HomeController@index');

$router->get('/products', 'ProductController@index');
$router->get('/products/{id}', 'ProductController@detail');

$router->get('/cart', 'CartController@index');
$router->post('/cart/add', 'CartController@add');
$router->post('/cart/update', 'CartController@update');
$router->post('/cart/remove/{id}', 'CartController@remove');
$router->post('/cart/clear', 'CartController@clear');

$router->get('/checkout', 'CheckoutController@index');
$router->post('/checkout', 'CheckoutController@process');
$router->get('/order-success', 'CheckoutController@success');

$router->get('/services', 'ServiceController@index');
$router->post('/services', 'ServiceController@store');

$router->get('/track', 'TrackController@index');

// ==================== RUTE PANEL PENGELOLA (ADMIN) ====================
$router->get('/admin/login', 'Admin\\AuthController@showLogin');
$router->post('/admin/login', 'Admin\\AuthController@login');
$router->get('/admin/logout', 'Admin\\AuthController@logout');

$router->get('/admin', 'Admin\\DashboardController@index');

$router->get('/admin/products', 'Admin\\ProductController@index');
$router->get('/admin/products/create', 'Admin\\ProductController@create');
$router->post('/admin/products/create', 'Admin\\ProductController@store');
$router->get('/admin/products/edit/{id}', 'Admin\\ProductController@edit');
$router->post('/admin/products/edit/{id}', 'Admin\\ProductController@update');
$router->post('/admin/products/delete/{id}', 'Admin\\ProductController@delete');

$router->get('/admin/product-orders', 'Admin\\ProductOrderController@index');
$router->get('/admin/product-orders/{id}', 'Admin\\ProductOrderController@detail');
$router->post('/admin/product-orders/{id}', 'Admin\\ProductOrderController@updateStatus');

$router->get('/admin/service-orders', 'Admin\\ServiceOrderController@index');
$router->get('/admin/service-orders/{id}', 'Admin\\ServiceOrderController@detail');
$router->post('/admin/service-orders/{id}', 'Admin\\ServiceOrderController@update');

// Dispatch Request
$router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/');
