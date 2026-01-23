<?php
namespace App\Controllers;

use App\Core\View;
use App\Repository\IncidentRepository;

class HerosInterventionControllers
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

        // Vérification de l'authentification
        if (empty($_SESSION['user']['id'])) {
            http_response_code(403);
            return View::render('pages/403', [
                'title'   => 'Accès refusé',
                'message' => 'Vous devez être connecté.'
            ]);
        }

        // Vérification du rôle (1 et 2 = héros autorisés)
        $roleId = (int) ($_SESSION['user']['role_idrole'] ?? 0);
        if (!in_array($roleId, [1, 2], true)) {
            http_response_code(403);
            return View::render('pages/403', [
                'title'   => 'Accès refusé',
                'message' => 'Seul un héros peut accéder à cette page.'
            ]);
        }

        // Filtres GET
        $statusFilter   = $_GET['status'] ?? 'open';
        $priorityFilter = $_GET['priority'] ?? null;

        // Récupérer les incidents par statut
        $incidents = $this->incidentRepository->getIncidentsByStatus($statusFilter);

        // Filtrage par priorité si défini
        if (!empty($priorityFilter)) {
            $incidents = array_filter($incidents, fn($incident) => ($incident['priority'] ?? '') === $priorityFilter);
        }

        // Priorité aux incidents d’aujourd’hui
        $today = date('Y-m-d');
        usort($incidents, function ($a, $b) use ($today) {
            $aToday = str_starts_with($a['date'] ?? '', $today);
            $bToday = str_starts_with($b['date'] ?? '', $today);

            if ($aToday === $bToday) {
                // Plus récent d'abord
                return strcmp($b['date'] ?? '', $a['date'] ?? '');
            }

            // Les incidents d’aujourd’hui avant les autres
            return $aToday ? -1 : 1;
        });

        // Rendu de la vue
        return View::render('pages/herointervention', [
            'title'          => 'Demande d\'intervention',
            'incidents'      => $incidents,
            'statusFilter'   => $statusFilter,
            'priorityFilter' => $priorityFilter,
        ]);
    }
}
