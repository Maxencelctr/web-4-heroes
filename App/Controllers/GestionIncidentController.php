<?php
namespace App\Controllers;

use App\Core\View;
use App\Repository\IncidentRepository;

class GestionIncidentController
{
    private IncidentRepository $incidentRepository;

    public function __construct()
    {
        $this->incidentRepository = new IncidentRepository();
    }

    public function index(): string
    {
        // Démarrer la session si nécessaire
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Vérifier si l'utilisateur est connecté
        if (!isset($_SESSION['user']) || !isset($_SESSION['user']['id'])) {
            http_response_code(403);
            return View::render('pages/403', [
                'title' => 'Accès refusé',
                'message' => 'Vous devez être connecté pour accéder à cette page.'
            ]);
        }

        // Vérifier le rôle de l'utilisateur
        $roleId = (int)$_SESSION['user']['role_idrole'];


        if ($roleId !== 1) {
            http_response_code(403);
            return View::render('pages/403', [
                'title' => 'Accès refusé',
                'message' => 'Seul l\'admin peut accéder à cette page.'
            ]);
        }

        // L'utilisateur est admin, on récupère les incidents
        $incidents = $this->incidentRepository->getAllIncident();

        return View::render('pages/gestionincident', [
            'title' => 'Gestion des incidents',
            'incidents' => $incidents,
        ]);
    }
}
