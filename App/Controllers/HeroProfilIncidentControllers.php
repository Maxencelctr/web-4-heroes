<?php
namespace App\Controllers;

use App\Core\View;
use App\Repository\IncidentRepository;
use App\Repository\HeroProfileRepository;
use App\Repository\VillainProfileRepository;
use App\Repository\InterventionRepository;

class HeroProfilIncidentControllers
{
    private IncidentRepository $incidentRepository;
    private InterventionRepository $interventionRepository;
    private HeroProfileRepository $heroRepository;
    private VillainProfileRepository $villainRepository;

    public function __construct()
    {
        $this->incidentRepository = new IncidentRepository();
        $this->interventionRepository = new InterventionRepository();
        $this->heroRepository = new HeroProfileRepository();
        $this->villainRepository = new VillainProfileRepository();
    }

    public function index(): string
    {
        // Démarrer session si nécessaire
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Vérifier si un héros est connecté
        if (!isset($_SESSION['user']) || $_SESSION['user']['role_idrole'] != 2) {
            http_response_code(403);
            return View::render('pages/403', [
                'title' => 'Accès refusé',
                'message' => 'Seul un héros peut accéder à cette page.'
            ]);
        }

        $heroUserId = $_SESSION['user']['id'];

        // Récupérer le profil héros lié à l'utilisateur
        $heroes = $this->heroRepository->getAllHeroes();
        $heroProfile = null;
        foreach ($heroes as $hero) {
            if ($hero['users_id'] == $heroUserId) {
                $heroProfile = $hero;
                break;
            }
        }

        if (!$heroProfile) {
            return View::render('pages/404', [
                'title' => 'Héros introuvable',
                'message' => 'Votre profil héros est introuvable.'
            ]);
        }

        $heroId = $heroProfile['id'];

        // Récupérer les interventions du héros via la méthode du repository
        $interventions = $this->interventionRepository->getInterventionsByHero($heroId);

        // Afficher la vue
        return View::render('pages/heroprofilincident', [
            'title' => 'Mon historique d\'interventions',
            'interventions' => $interventions,
            'heroProfile' => $heroProfile,
        ]);
    }
}
