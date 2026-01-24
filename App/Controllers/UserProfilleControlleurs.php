<?php
namespace App\Controllers;

use App\Repository\UserRepository;
use App\Core\View;

class UserProfilleControlleurs
{
    private UserRepository $userRepository;



    public function __construct()
    {
        $this->userRepository = new UserRepository();
    }


    /**
     * Page profil utilisateur connecté
     */
    public function svp(): void
    {
        // Vérifie si l'utilisateur est connecté
        if (!isset($_SESSION['user'])) {
            header('Location: /web-4-heros/login');
            exit;
        }

        // Récupération de l'ID utilisateur depuis la session
        $userId = (int) $_SESSION['user']['id'];

        // Récupération des infos utilisateur
        $user = $this->userRepository->findById($userId);

        // Affichage de la vue
        echo View::render('pages/userprofille', [
            'user' => $user
        ]);
    }

}
