<?php
namespace App\Controllers;

use App\Core\View;
use App\Repository\UserRepository;

class CitoyensController
{
    private UserRepository $userRepository;

    public function __construct()
    {
        $this->userRepository = new UserRepository();
    }

    public function index(): string
    {
        // Récupérer l'utilisateur connecté
        $user = null;
        if (isset($_SESSION['user']['id'])) {
            $user = $this->userRepository->findById((int)$_SESSION['user']['id']);
        } elseif (isset($_SESSION['id'])) {
            $user = $this->userRepository->findById((int)$_SESSION['id']);
        }

        return View::render('pages/citoyens', [
            'title' => 'Citoyens',
            'user' => $user
        ]);
    }
}
