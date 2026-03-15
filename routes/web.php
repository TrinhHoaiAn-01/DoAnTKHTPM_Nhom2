<?php

declare(strict_types=1);

use App\Controllers\Web\AuthController;
use App\Controllers\Web\ContactController;
use App\Controllers\Web\HomeController;
use App\Controllers\Web\PageController;
use App\Controllers\Web\ProductController;
use App\Controllers\Web\ProfileController;
use App\Controllers\Web\Admin\AdminCategoryController;
use App\Controllers\Web\Admin\AdminDashboardController;
use App\Controllers\Web\Admin\AdminProductController;

$router = $app->router();

$router->get('/', [HomeController::class, 'index']);
$router->get('/categories', [ProductController::class, 'categories']);
$router->get('/products', [ProductController::class, 'index']);
$router->get('/products/{slug}', [ProductController::class, 'show']);

$router->get('/login', [AuthController::class, 'showLogin'], ['guest']);
$router->post('/login', [AuthController::class, 'login'], ['guest']);
$router->get('/register', [AuthController::class, 'showRegister'], ['guest']);
$router->post('/register', [AuthController::class, 'register'], ['guest']);
$router->post('/logout', [AuthController::class, 'logout'], ['auth']);

$router->get('/profile', [ProfileController::class, 'show'], ['auth']);
$router->post('/profile', [ProfileController::class, 'update'], ['auth']);

$router->get('/gioi-thieu', [PageController::class, 'about']);
$router->get('/lien-he', [ContactController::class, 'show']);
$router->post('/lien-he', [ContactController::class, 'submit']);

$router->group('/admin', static function ($router): void {
    $router->get('/', [AdminDashboardController::class, 'index'], ['admin']);

    $router->get('/categories', [AdminCategoryController::class, 'index'], ['admin']);
    $router->get('/categories/create', [AdminCategoryController::class, 'create'], ['admin']);
    $router->post('/categories/create', [AdminCategoryController::class, 'store'], ['admin']);
    $router->get('/categories/{id}/edit', [AdminCategoryController::class, 'edit'], ['admin']);
    $router->post('/categories/{id}/edit', [AdminCategoryController::class, 'update'], ['admin']);
    $router->post('/categories/{id}/delete', [AdminCategoryController::class, 'delete'], ['admin']);

    $router->get('/products', [AdminProductController::class, 'index'], ['admin']);
    $router->get('/products/create', [AdminProductController::class, 'create'], ['admin']);
    $router->post('/products/create', [AdminProductController::class, 'store'], ['admin']);
    $router->get('/products/{id}/edit', [AdminProductController::class, 'edit'], ['admin']);
    $router->post('/products/{id}/edit', [AdminProductController::class, 'update'], ['admin']);
    $router->post('/products/{id}/delete', [AdminProductController::class, 'delete'], ['admin']);
});
