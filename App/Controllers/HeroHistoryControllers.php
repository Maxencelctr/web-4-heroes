<?php
namespace App\Controllers;

use App\Core\View;
use App\Repository\InterventionRepository;
use App\Repository\IncidentRepository;
use App\Repository\ReviewRepository;

class HeroHistoryControllers
{
    private InterventionRepository $interventionRepository;
    private IncidentRepository $incidentRepository;
    private ReviewRepository $reviewRepository;

    public function __construct()
    {
        $this->interventionRepository = new InterventionRepository();
        $this->incidentRepository = new IncidentRepository();
        $this->reviewRepository = new ReviewRepository();
    }

    public function history(): string
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['user'])) {
            http_response_code(403);
            return View::render('pages/403', [
                'title' => 'Accès refusé',
                'message' => 'Vous devez être connecté.'
            ]);
        }

        $roleId = (int) $_SESSION['user']['role_idrole'];
        if (!in_array($roleId, [1,2], true)) {
            http_response_code(403);
            return View::render('pages/403', [
                'title' => 'Accès refusé',
                'message' => 'Seul hero peut accéder à cette page.'
            ]);
        }

        $heroId = $_SESSION['user']['id'];

        // Récupérer toutes les interventions fermées pour ce héros
        $interventions = $this->interventionRepository->getInterventionsByHero($heroId);

        // Filtrer uniquement celles dont le statut est 'close'
        $interventionsClosed = array_filter($interventions, fn($iv) => ($iv['intervention_status'] ?? '') === 'close');

        // Ajouter les informations de review si existante
        foreach ($interventionsClosed as &$iv) {
            $reviewId = $iv['review_idreview'] ?? null;
            if ($reviewId) {
                $review = $this->reviewRepository->findById($reviewId);
                $iv['review'] = $review['reviewnote'] ?? '-';
            } else {
                $iv['review'] = '-';
            }
        }
        unset($iv); // pour éviter les références persistantes

        return View::render('pages/hero_history', [
            'title' => 'Historique des interventions',
            'interventions' => $interventionsClosed
        ]);
    }
}
