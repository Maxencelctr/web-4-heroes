<?php

require_once __DIR__ . '/App/Core/Autoload.php';
require_once __DIR__ . '/config/config.php';

use App\Core\Router;
use App\Controllers\HomeController;
use App\Controllers\IncidentController;

use App\Controllers\UserController;
use App\Controllers\CitoyensController;
use App\Controllers\MyAccountController;
use App\Controllers\AdminDashboardControllers;


$router = new Router();

// Toutes les routes AVANT dispatch
$router->get('/', [HomeController::class, 'index']);
$router->get('/incident', [IncidentController::class, 'show']);
$router->get('/citoyens', [CitoyensController::class, 'index']);
$router->get('/myaccount', [MyAccountController::class, 'index']);
$router->get('/Daschboard', [AdminDashboardControllers::class, 'index']);

//Inscritpion
$router->get('/inscription', [UserController::class, 'register']);
$router->post('/inscription', [UserController::class, 'register']);

// Dispatch final
$router->dispatch($_SERVER['REQUEST_URI'], $_SERVER['REQUEST_METHOD']);
