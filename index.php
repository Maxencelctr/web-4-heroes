<?php

require_once __DIR__ . '/App/Core/Autoload.php';

use App\Core\Router;
use App\Controllers\HomeController;
use App\Controllers\IncidentController;
use App\Controllers\CitoyensController;

$router = new Router();

// Home
$router->get('/', [HomeController::class, 'index']);

// Incident
$router->get('/incident', [IncidentController::class, 'show']);
$router->get('/citoyens', [CitoyensController::class, 'index']);

$router->dispatch($_SERVER['REQUEST_URI'], $_SERVER['REQUEST_METHOD']);


