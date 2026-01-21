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
        // Session
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Authentification
        if (!isset($_SESSION['user']['id'])) {
            http_response_code(403);
            return View::render('pages/403', [
                'title' => 'Accès refusé',
                'message' => 'Vous devez être connecté.'
            ]);
        }

        // Autorisation (roles 1 & 2)
        $roleId = (int) $_SESSION['user']['role_idrole'];
        if (!in_array($roleId, [1, 2], true)) {
            http_response_code(403);
            return View::render('pages/403', [
                'title' => 'Accès refusé',
                'message' => 'Seul hero/admin peut accéder à cette page.'
            ]);
        }

        //  Filtres
        $statusFilter   = $_GET['status']   ?? 'open';
        $priorityFilter = $_GET['priority'] ?? null;

        //  Récupération des incidents
        $incidents = $this->incidentRepository->getIncidentsByStatus($statusFilter);

        //  Filtre par priorité
        if (!empty($priorityFilter)) {
            $incidents = array_filter($incidents, function ($incident) use ($priorityFilter) {
                return isset($incident['priority']) && $incident['priority'] === $priorityFilter;
            });
        }


        //Priorité aux incidents d’aujourd’hui
        $today = date('Y-m-d');

        usort($incidents, function ($a, $b) use ($today) {
            $aToday = str_starts_with($a['date'], $today);
            $bToday = str_starts_with($b['date'], $today);

            if ($aToday === $bToday) {
                return strcmp($b['date'], $a['date']); // plus récent d'abord
            }

            return $aToday ? -1 : 1;
        });

        // Vue
        return View::render('pages/herointervention', [
            'title'          => 'Demande d\'intervention',
            'incidents'      => $incidents,
            'statusFilter'   => $statusFilter,
            'priorityFilter' => $priorityFilter,
        ]);
    }
}
