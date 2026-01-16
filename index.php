<?php

require_once __DIR__ . '/App/Core/Autoload.php';
require_once __DIR__ . '/config/config.php';

use App\Core\Router;
use App\Controllers\HomeController;
use App\Controllers\IncidentController;

use App\Controllers\UserController;
use App\Controllers\CitoyensController;
use App\Controllers\MyAccountController;


$router = new Router();

// Toutes les routes AVANT dispatch
$router->get('/', [HomeController::class, 'index']);
$router->get('/incident', [IncidentController::class, 'show']);
$router->get('/citoyens', [CitoyensController::class, 'index']);
$router->get('/myaccount', [MyAccountController::class, 'index']);

//Inscritpion
$router->get('/inscription', [UserController::class, 'register']);
$router->post('/inscription', [UserController::class, 'register']);
//
//// Mot de passe oublié
//$router->get('/forgot-password', [UserController::class, 'forgotPassword']);
//$router->post('/forgot-password', [UserController::class, 'forgotPassword']);
//
//// Réinitialisation
//$router->get('/reset-password', [UserController::class, 'resetPassword']);
//$router->post('/reset-password', [UserController::class, 'resetPassword']);

// Dispatch final
$router->dispatch($_SERVER['REQUEST_URI'], $_SERVER['REQUEST_METHOD']);
