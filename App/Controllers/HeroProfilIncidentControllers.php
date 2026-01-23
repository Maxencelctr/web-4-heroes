<?php
namespace App\Controllers;

use App\Core\View;
use App\Repository\HeroProfileRepository;
use App\Repository\InterventionRepository;

class HeroProfilIncidentControllers
{
    private InterventionRepository $interventionRepository;
    private HeroProfileRepository $heroRepository;

    public function __construct()
    {
        $this->interventionRepository = new InterventionRepository();
        $this->heroRepository = new HeroProfileRepository();
    }

    public function index(): string
    {
        // Démarrer la session si nécessaire
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Vérifier si un utilisateur est connecté
        if (!isset($_SESSION['user'])) {
            http_response_code(403);
            return View::render('pages/403', [
                'title' => 'Accès refusé',
                'message' => 'Vous devez être connecté pour accéder à cette page.'
            ]);
        }

        // Autorisation (roles 1 & 2)
        $roleId = (int) $_SESSION['user']['role_idrole'];
        if (!in_array($roleId, [1,2], true)) {
            http_response_code(403);
            return View::render('pages/403', [
                'title' => 'Accès refusé',
                'message' => 'Seul hero peut accéder à cette page.'
            ]);
        }

        $heroUserId = (int)$_SESSION['user']['id'];

        // Récupérer le profil héros associé à l'utilisateur
        $heroProfile = $this->heroRepository->findByUserId($heroUserId);

        if (!$heroProfile) {
            http_response_code(404);
            return View::render('pages/404', [
                'title' => 'Héros introuvable',
                'message' => 'Votre profil héros est introuvable.'
            ]);
        }

        $heroId = (int)$heroProfile['id'];

        // Récupérer les interventions du héros
        $interventions = $this->interventionRepository->getInterventionsByHero($heroId);

        // Afficher la vue
        return View::render('pages/heroprofilincident', [
            'title' => 'interventions',
            'interventions' => $interventions,
            'heroProfile' => $heroProfile,
        ]);
    }
}
