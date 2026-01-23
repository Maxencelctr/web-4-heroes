<?php
namespace App\Controllers;

use App\Core\View;
use App\Repository\IncidentRepository;
use App\Repository\InterventionRepository;

class takeIncident
{
    private IncidentRepository $incidentRepository;
    private InterventionRepository $interventionRepository;

    public function __construct()
    {
        $this->incidentRepository = new IncidentRepository();
        $this->interventionRepository = new InterventionRepository();
    }

    // Méthode pour prendre un incident
    public function takeIncident(): void
    {
        // Démarrer la session si nécessaire
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Vérifier utilisateur connecté
        if (!isset($_SESSION['user']) || !isset($_SESSION['user']['id'])) {
            http_response_code(403);
            exit('Accès refusé');
        }

        $heroId = (int)$_SESSION['user']['id'];
        $incidentId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

        if ($incidentId <= 0) {
            http_response_code(400);
            exit('Incident invalide');
        }

        //  Mettre à jour le statut de l'incident
        $this->incidentRepository->updateStatus($incidentId, 'progress');

        //  Créer l'intervention
        $this->interventionRepository->save([
            'incident_id' => $incidentId,
            'hero_profile_id' => $heroId,
            'status' => 'progress',
            'date_open' => date('Y-m-d H:i:s'),
            'date_close' => null,
            'review' => '',
        ]);

        // Redirection vers la liste des incidents
        header("Location: /web-4-heros/gestion-incidents");
        exit();
    }
}
