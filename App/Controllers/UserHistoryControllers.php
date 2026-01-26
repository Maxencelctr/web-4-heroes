<?php
namespace App\Controllers;

use App\Repository\UserRepository;
use App\Repository\IncidentRepository;
use App\Core\View;

class UserHistoryControllers
{
    private UserRepository $userRepository;
    private IncidentRepository $incidentRepository;

    public function __construct()
    {
        $this->userRepository = new UserRepository();
        $this->incidentRepository = new IncidentRepository();
    }

    public function svn(): void
    {
        // La session doit déjà être démarrée
        if (!isset($_SESSION['user'])) {
            header('Location: /web-4-heros/login');
            exit;
        }

        $userId = (int) $_SESSION['user']['id'];

        // Récupérer les incidents de l'utilisateur connecté
        $incidents = $this->incidentRepository->getIncidentsByUserId($userId);

        echo View::render('pages/userhistory', [
            'incidents' => $incidents
        ]);
    }
}
