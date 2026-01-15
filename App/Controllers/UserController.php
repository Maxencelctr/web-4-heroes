<?php

require_once dirname(__DIR__) . '/Core/User.php';
require_once dirname(__DIR__) . '/Repository/UserRepository.php';

class UserController {
    private UserRepository $repo;

    public function __construct(PDO $pdo) {
        $this->repo = new UserRepository($pdo);
    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $user = new User();
            try {
                // On récupère les données du formulaire
                $user->setFirstname($_POST['firstname']);
                $user->setLastname($_POST['lastname']);
                $user->setEmail($_POST['email']);
                $user->setPwd($_POST['password']); // Haché dans le setter !
                $user->setGender($_POST['gender']);
                $user->setBirthdate($_POST['birthdate']);
                $user->setPhone($_POST['phone']);
                $user->setVille($_POST['ville']);
                $user->setRue($_POST['rue']);
                $user->setNumrue((int)$_POST['numrue']);
                $user->setPays($_POST['pays']);
                $user->setCodepostal((int)$_POST['codepostal']);

                if ($this->repo->save($user)) {
                    echo "Succès : Compte créé pour " . $user->getFirstname();
                }
            } catch (Exception $e) {
                echo "Erreur : " . $e->getMessage();
            }
        }
    }
}