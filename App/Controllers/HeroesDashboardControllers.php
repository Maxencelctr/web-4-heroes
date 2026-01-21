<?php
namespace App\Controllers;

use App\Core\View;

class HeroesDashboardControllers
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

        // Vérifier le rôle de l'utilisateur
        $roleId = (int)$_SESSION['user']['role_idrole'];
        if ($roleId >= 2) {
            http_response_code(403);
            return View::render('pages/403', [
                'title' => 'Accès refusé',
                'message' => 'Seul les heroes peut accéder à cette page.'
            ]);
        }

        // Rend la vue du dashboard
        return View::render('pages/heroesdashboard', [
            'title' => 'Dashboard'
        ]);
    }
}
