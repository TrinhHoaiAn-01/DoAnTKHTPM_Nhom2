<?php

declare(strict_types=1);

use App\Controllers\Api\AuthApiController;
use App\Controllers\Api\ContactApiController;
use App\Controllers\Api\HomeApiController;
use App\Controllers\Api\PageApiController;
use App\Controllers\Api\ProductApiController;
use App\Controllers\Api\ProfileApiController;

$router = $app->router();

$router->group('/api', static function ($router): void {
    $router->get('/home', [HomeApiController::class, 'index']);
    $router->get('/categories', [ProductApiController::class, 'categories']);
    $router->get('/products', [ProductApiController::class, 'index']);
    $router->get('/products/{slug}', [ProductApiController::class, 'show']);
    $router->get('/pages/{slug}', [PageApiController::class, 'show']);

    $router->post('/auth/register', [AuthApiController::class, 'register'], ['guest']);
    $router->post('/auth/login', [AuthApiController::class, 'login'], ['guest']);
    $router->post('/auth/logout', [AuthApiController::class, 'logout'], ['auth']);

    $router->get('/profile', [ProfileApiController::class, 'show'], ['auth']);
    $router->post('/profile', [ProfileApiController::class, 'update'], ['auth']);

    $router->post('/contact', [ContactApiController::class, 'submit']);
});
