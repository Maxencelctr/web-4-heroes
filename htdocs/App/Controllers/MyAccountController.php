<?php
namespace App\Controllers;

use App\Core\Form;
use App\Core\View;
use App\Core\User;
use App\Repository\UserRepository;

class MyAccountController {
    private $repo = null;

    // Récupération du Repo (Lazy Loading)
    private function getRepo(): UserRepository {
        if ($this->repo === null) {
            // Utilise le UserRepository basé sur mysqli et la classe Database
            $this->repo = new UserRepository();
        }
        return $this->repo;
    }

    /**
     * Récupère l'id utilisateur depuis la session sans modifier LoginController
     * Gère plusieurs formats possibles: $_SESSION['user']['id'], $_SESSION['user_id'], $_SESSION['id']
     */
    private function getLoggedInUserIdFromSession(): ?int
    {
        if (isset($_SESSION['user']) && is_array($_SESSION['user']) && isset($_SESSION['user']['id'])) {
            return (int)$_SESSION['user']['id'];
        }
        if (isset($_SESSION['user_id'])) {
            return (int)$_SESSION['user_id'];
        }
        if (isset($_SESSION['id'])) {
            return (int)$_SESSION['id'];
        }
        return null;
    }

    public function index(): string {
        // 1. On vérifie si l'utilisateur est connecté sans imposer un format de session unique
        $userId = $this->getLoggedInUserIdFromSession();
        if ($userId === null) {
            header('Location: /web-4-heros/login');
            exit;
        }

        // 2. On récupère les vraies données de la BDD
        $user = $this->getRepo()->findById($userId);

        // 3. Si le formulaire est envoyé
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                // Mise à jour de l'objet User avec les nouvelles données du formulaire
                $user->setEmail($_POST['email']);
                $user->setPhone($_POST['phone']);
                $user->setNumrue((int)$_POST['numrue']);
                $user->setRue($_POST['rue']);
                $user->setCodepostal((int)$_POST['codepostal']);
                $user->setVille($_POST['ville']);
                $user->setPays($_POST['pays']);

                if ($this->getRepo()->update($user)) {
                    $success = "Profil mis à jour avec succès !";
                }
            } catch (\Exception $e) {
                $error = $e->getMessage();
            }
        }

        // 4. Génération du formulaire avec les valeurs de l'objet $user
        $form = new Form();

        $form->debutForm('POST', '/web-4-heros/my-account')
            // --- INFOS NON MODIFIABLES (on utilise les getters de l'objet) ---
            ->open('mb-3')
            ->ajoutLabelFor('lastname', 'Nom')
            ->ajoutInput('text', 'lastname', ['value' => $user->getLastname(), 'disabled' => true, 'class' => 'form-control'])
            ->close()

            // --- INFOS MODIFIABLES ---
            ->open('mb-3')
            ->ajoutLabelFor('email', 'Adresse email')
            ->ajoutInput('email', 'email', ['value' => $user->getEmail(), 'required' => true, 'class' => 'form-control'])
            ->close()

            ->row()
                ->col('col-md-6 mb-3')
                    ->ajoutLabelFor('phone', 'Téléphone')
                    ->ajoutInput('text', 'phone', ['value' => $user->getPhone(), 'class' => 'form-control'])
                ->close()
                ->col('col-md-3 mb-3')
                    ->ajoutLabelFor('numrue', 'Numéro de rue')
                    ->ajoutInput('number', 'numrue', ['value' => (string)$user->getNumrue(), 'class' => 'form-control', 'min' => 0])
                ->close()
                ->col('col-md-3 mb-3')
                    ->ajoutLabelFor('codepostal', 'Code postal')
                    ->ajoutInput('number', 'codepostal', ['value' => (string)$user->getCodepostal(), 'class' => 'form-control', 'min' => 0])
                ->close()
            ->close()

            ->open('mb-3')
            ->ajoutLabelFor('rue', 'Rue')
            ->ajoutInput('text', 'rue', ['value' => $user->getRue(), 'class' => 'form-control'])
            ->close()

            ->row()
                ->col('col-md-6 mb-3')
                    ->ajoutLabelFor('ville', 'Ville')
                    ->ajoutInput('text', 'ville', ['value' => $user->getVille(), 'class' => 'form-control'])
                ->close()
                ->col('col-md-6 mb-3')
                    ->ajoutLabelFor('pays', 'Pays')
                    ->ajoutInput('text', 'pays', ['value' => $user->getPays(), 'class' => 'form-control'])
                ->close()
            ->close()

            ->open('text-center mt-4')
            ->ajoutBouton('Enregistrer les modifications', ['type' => 'submit', 'class' => 'btn btn-success px-4'])
            ->close()
            ->finForm();

        return View::render('pages/myaccount', [
            'title' => 'Mon compte',
            'form'  => $form->create(),
            'success' => $success ?? null,
            'error' => $error ?? null
        ]);
    }
}
