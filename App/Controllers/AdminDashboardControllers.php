<?php
namespace App\Controllers;

use App\Core\View;

class AdminDashboardControllers
{
    public function index(): string
    {
        // Démarre la session seulement si elle n'est pas déjà active
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Vérifie si l'utilisateur est connecté
        if (!isset($_SESSION['user'])) {
            header('Location: /web-4-heros/login');
            exit;
        }

        // Rend la vue du dashboard
        return View::render('pages/AdminDashboard', [
            'title' => 'Dashboard'
        ]);
    }
}
