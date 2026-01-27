<?php
namespace App\Controllers;

use App\Repository\UserRepository;
use App\Repository\IncidentRepository;
use App\Repository\ReviewRepository;
use App\Repository\InterventionRepository;
use App\Core\View;

class UserHistoryControllers
{
    private UserRepository $userRepository;
    private IncidentRepository $incidentRepository;
    private ReviewRepository $reviewRepository;

    public function __construct()
    {
        $this->userRepository = new UserRepository();
        $this->incidentRepository = new IncidentRepository();
        $this->reviewRepository = new ReviewRepository();
    }

    public function svn(): void
    {
        if (!isset($_SESSION['user'])) {
            header('Location: /web-4-heros/login');
            exit;
        }

        $userId = (int) $_SESSION['user']['id'];

        // Incidents de l'utilisateur
        $incidents = $this->incidentRepository->getIncidentsByUserId($userId);

        //  AJOUT DES REVIEWS POUR CHAQUE INCIDENT
        foreach ($incidents as &$incident) {

            // il faut récupérer le review_id via l'intervention liée
            // si ta requête SQL join déjà intervention → utilise ce champ direct
            $reviewId = $incident['review_idreview'] ?? null;

            if ($reviewId) {
                $review = $this->reviewRepository->findById((int)$reviewId);
                $incident['review'] = $review['reviewnote'] ?? '-';
            } else {
                $incident['review'] = '-';
            }
        }
        unset($incident);

        echo View::render('pages/userhistory', [
            'incidents' => $incidents
        ]);
    }
}
