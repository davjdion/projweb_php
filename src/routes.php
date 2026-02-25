<?php

use App\Controllers\HomeController;
use App\Controllers\UserController;
use App\Controllers\ProductController;
use App\Controllers\CartController;

// Initialize controllers
$homeController = new HomeController();
$userController = new UserController($db);
$productController = new ProductController($db);
$cartController = new CartController($db);

// Home route
$app->get('/', [$homeController, 'index']);

// Authentication routes
$app->get('/login', [$userController, 'showLoginForm']);
$app->post('/login', [$userController, 'login']);
$app->get('/logout', [$userController, 'logout']);

// Product routes
$app->get('/products', [$productController, 'index']);
$app->get('/products/{id}', [$productController, 'show']);

// Cart routes
$app->get('/cart', [$cartController, 'index']);
$app->post('/cart/add', [$cartController, 'add']);
$app->post('/cart/update/{id}', [$cartController, 'update']);
$app->post('/cart/remove/{id}', [$cartController, 'remove']);
