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

        $userId = $_SESSION['user_id'] ?? null;

        if (!$userId) {
            header('Location: /login');
            exit;
        }

        // Récupérer l'objet User
        $user = $this->userRepository->findById($userId);
        if (!$user) {
            die('Utilisateur introuvable.');
        }

        // Récupérer les incidents de l'utilisateur
        $incidents = $this->incidentRepository->getIncidentsByUserId($userId);

        // Rendu de la vue via App\Core\View
        View::render('pages/userhistory', [
            'user' => $user,
            'incidents' => $incidents
        ]);
    }
}
