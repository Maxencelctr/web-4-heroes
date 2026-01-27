<?php
session_start();

require __DIR__ . '/../vendor/autoload.php';
$config = require __DIR__ . '/../config/config.php';

use App\Core\Router;

use App\Controllers\HomeController;
use App\Controllers\IncidentController;
use App\Controllers\LoginController;
use App\Controllers\InscriptionController;
use App\Controllers\CitoyensController;
use App\Controllers\MyAccountController;
use App\Controllers\AdminDashboardControllers;
use App\Controllers\EncyclopedieController;
use App\Controllers\GestionIncidentController;
use App\Controllers\IncidentActionController;
use App\Controllers\MovieController;
use App\Controllers\HeroesDashboardControllers;
use App\Controllers\HerosInterventionControllers;
use App\Controllers\HeroProfilIncidentControllers;
use App\Controllers\ForgotPasswordController;
use App\Controllers\UserProfilleControlleurs;
use App\Controllers\UserHistoryControllers;
use App\Controllers\ReviewControllers;
use App\Controllers\HeroHistoryControllers;

$router = new Router();

// Home
$router->get('/', [HomeController::class, 'index']);

// Pages
$router->get('/citoyens', [CitoyensController::class, 'index']);
$router->get('/myaccount', [MyAccountController::class, 'index']);
$router->get('/my-account', [MyAccountController::class, 'index']);
$router->post('/my-account', [MyAccountController::class, 'index']);
$router->get('/Daschboard', [AdminDashboardControllers::class, 'index']);
$router->get('/encyclopedie', [EncyclopedieController::class, 'index']);
$router->get('/movies', [MovieController::class, 'index']);
$router->get('/heroesdashboard', [HeroesDashboardControllers::class, 'index']); //
$router->get("/herointervention", [HerosInterventionControllers::class, 'index']);
$router->get('/heroprofilincident', [HeroProfilIncidentControllers::class, 'index']);
$router->get('/mon-espace', [UserProfilleControlleurs::class, 'svp']);
$router->get('/userhistory', [UserHistoryControllers::class, 'svn']);
$router->get('/herohistory', [HeroHistoryControllers::class, 'history']);


// review and close
$router->get('/review', [ReviewControllers::class, 'index']);
$router->get('/review', [ReviewControllers::class, 'review']);
$router->post('/review', [ReviewControllers::class, 'review']);


//Incident Gestion
$router->get('/gestionincident', [GestionIncidentController::class, 'index']);
$router->get('/gestionincident/take', [GestionIncidentController::class, 'takeIncident']);

// Incident GET + POST
$router->get('/incident', [IncidentController::class, 'nonaffiche']);
$router->post('/incident', [IncidentController::class, 'donne']);

// Edit incident
$router->get('/incident-action/edit', [IncidentActionController::class, 'edit']);
$router->post('/incident-action/edit', [IncidentActionController::class, 'update']);

// Delete incident
$router->get('/incident-action/delete', [IncidentActionController::class, 'delete']);

// Inscription GET + POST
$router->get('/inscription', [InscriptionController::class, 'show']);
$router->post('/inscription', [InscriptionController::class, 'submit']);

// Connexion GET + POST
$router->get('/login', [LoginController::class, 'show']);
$router->post('/login', [LoginController::class, 'submit']);
$router->post('/logout', [LoginController::class, 'logout']);

// Formulaire de demande
$router->get('/forgot-password', [ForgotPasswordController::class, 'request']);
$router->post('/forgot-password', [ForgotPasswordController::class, 'sendEmail']);

// Formulaire de changement (depuis le mail)
$router->get('/reset-password', [ForgotPasswordController::class, 'resetForm']);
$router->post('/reset-password', [ForgotPasswordController::class, 'updatePassword']);


$router->get('/api/movies', [MovieController::class, 'json']);


// Dispatch
$router->dispatch($_SERVER['REQUEST_URI'], $_SERVER['REQUEST_METHOD']);
