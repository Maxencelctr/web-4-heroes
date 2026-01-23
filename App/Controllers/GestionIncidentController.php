<?php
namespace App\Controllers;

use App\Core\View;
use App\Repository\IncidentRepository;
use App\Repository\InterventionRepository;
use App\Repository\HeroProfileRepository;

class GestionIncidentController
{
    private IncidentRepository $incidentRepository;
    private InterventionRepository $interventionRepository;

    public function __construct()
    {
        $this->incidentRepository = new IncidentRepository();
        $this->interventionRepository = new InterventionRepository();
    }

    public function index(): string
    {
        if (session_status() === PHP_SESSION_NONE) session_start();

        if (!isset($_SESSION['user']['id'])) {
            http_response_code(403);
            return View::render('pages/403', [
                'title' => 'Accès refusé',
                'message' => 'Vous devez être connecté.'
            ]);
        }

        $roleId = (int)$_SESSION['user']['role_idrole'];
        if ($roleId !== 1) {
            http_response_code(403);
            return View::render('pages/403', [
                'title' => 'Accès refusé',
                'message' => 'Accès réservé à l’admin.'
            ]);
        }

        $statusFilter = $_GET['status'] ?? null;

        $incidents = $statusFilter
            ? $this->incidentRepository->getIncidentsByStatus($statusFilter)
            : $this->incidentRepository->getAllIncidents();

        return View::render('pages/gestionincident', [
            'title' => 'Gestion des incidents',
            'incidents' => $incidents,
            'statusFilter' => $statusFilter,
        ]);
    }

    public function takeIncident(): void
    {
        if (session_status() === PHP_SESSION_NONE) session_start();

        if (!isset($_SESSION['user']['id'])) {
            http_response_code(403);
            exit('Accès refusé');
        }

        $userId = (int)$_SESSION['user']['id'];
        $incidentId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

        if ($incidentId <= 0) {
            http_response_code(400);
            exit('Incident invalide');
        }

        //  Vérifier si l'incident est déjà pris
        if ($this->interventionRepository->existsForIncident($incidentId)) {
            header("Location: /web-4-heros/gestionincident?error=already_taken");
            exit();
        }

        //  Récupérer le profil héros
        $heroProfileRepo = new HeroProfileRepository();
        $heroProfile = $heroProfileRepo->findByUserId($userId);

        if (!$heroProfile) {
            http_response_code(400);
            exit('Aucun profil héros trouvé');
        }

        $heroProfileId = (int)$heroProfile['id'];

        //  Mettre l'incident en cours ( progress, PAS process)
        $this->incidentRepository->updateStatus($incidentId, 'progress');

        //  Créer l'intervention
        $this->interventionRepository->save([
            'incident_id' => $incidentId,
            'hero_profile_id' => $heroProfileId,
            'status' => 'progress',   //  valeur valide BDD
            'date_open' => date('Y-m-d H:i:s'),
            'date_close' => null,
            'review_idreview' => null //  pas de FK cassée
        ]);

        header("Location: /web-4-heros/gestionincident");
        exit();
    }

}
