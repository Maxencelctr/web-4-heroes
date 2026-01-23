<?php
namespace App\Controllers;

use App\Core\Form;
use App\Core\View;
use App\Repository\UserRepository;

class LoginController
{
    public function show(): string
    {
        // Démarre la session si elle n'est pas déjà active
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Redirige vers /incident si l'utilisateur est déjà connecté
        if (isset($_SESSION['user'])) {
            header('Location: /web-4-heros/incident');
            exit;
        }

        return View::render('pages/login', [
            'title' => 'Connexion',
            'form' => $this->buildForm()->create()
        ]);
    }

    public function submit(): string
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $required = ['email', 'pwd'];

        if (!Form::validate($_POST, $required)) {
            return View::render('pages/login', [
                'title' => 'Connexion',
                'form'  => $this->buildForm()->create(),
                'error' => 'Veuillez remplir email et mot de passe.'
            ]);
        }

        $email = trim($_POST['email']);
        $pwd   = $_POST['pwd'];

        $repo = new UserRepository();
        $user = $repo->findByEmail($email);

        if (!$user || !password_verify($pwd, $user['pwd'])) {
            return View::render('pages/login', [
                'title' => 'Connexion',
                'form'  => $this->buildForm()->create(),
                'error' => 'Email ou mot de passe incorrect.'
            ]);
        }

        // vérifier le hash
        if (!password_verify($pwd, $user['pwd'])) {
            return View::render('pages/login', [
                'title' => 'Connexion',
                'form'  => $this->buildForm()->create(),
                'error' => 'Email ou mot de passe incorrect.'
            ]);
        }

        $_SESSION['user'] = [
            'id' => (int)$user['id'],
            'role_idrole' => (int)$user['role_idrole'],
            'email' => $user['email']
        ];

        header('Location: /web-4-heros/myaccount');
        exit;
    }

    public function logout(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        session_destroy();
        header('Location: /web-4-heros/login');
        exit;
    }

    private function buildForm(): Form
    {
        $form = new Form();

        $form->debutForm('POST', '/web-4-heros/login')
            ->open('mb-3')
            ->ajoutLabelFor('email', 'Email', ['class' => 'form-label'])
            ->ajoutInput('email', 'email', ['class' => 'form-control', 'required' => true])
            ->close()
            ->open('mb-3')
            ->ajoutLabelFor('pwd', 'Mot de passe', ['class' => 'form-label'])
            ->ajoutInput('password', 'pwd', ['class' => 'form-control', 'required' => true])
            ->close()
            ->open('text-center mt-4')
            ->ajoutBouton('Se connecter', ['class' => 'btn btn-primary px-5'])
            ->close()
            ->finForm();

        return $form;
    }
}
