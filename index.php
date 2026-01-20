<?php
session_start();

require_once __DIR__ . '/vendor/Autoload.php';
require_once __DIR__ . '/config/config.php';

use App\Core\Router;
use App\Controllers\HomeController;
use App\Controllers\IncidentController;
use App\Controllers\LoginController;
use App\Controllers\CitoyensController;
use App\Controllers\MyAccountController;
use App\Controllers\AdminDashboardControllers;
use App\Controllers\InscriptionController;

$router = new Router();

// Home
$router->get('/', [HomeController::class, 'index']);

// Pages
$router->get('/citoyens', [CitoyensController::class, 'index']);
$router->get('/myaccount', [MyAccountController::class, 'index']);
$router->get('/my-account', [MyAccountController::class, 'index']);
$router->post('/my-account', [MyAccountController::class, 'index']);
$router->get('/Daschboard', [AdminDashboardControllers::class, 'index']);

// Incident  GET + POST
$router->get('/incident', [IncidentController::class, 'show']);
$router->post('/incident', [IncidentController::class, 'submit']);

// Inscription  GET + POST
$router->get('/inscription', [InscriptionController::class, 'show']);
$router->post('/inscription', [InscriptionController::class, 'submit']);

// Connexion  GET + POST
$router->get('/login', [LoginController::class, 'show']);     // affiche le formulaire
$router->post('/login', [LoginController::class, 'submit']);  // traite la connexion
$router->get('/logout', [LoginController::class, 'logout']);  // déconnexion


// Dispatch final
$router->dispatch($_SERVER['REQUEST_URI'], $_SERVER['REQUEST_METHOD']);
