<?php
namespace App\Controllers;

use App\Core\Form;
use App\Core\View;
use App\Repository\UserRepository;

class LoginController
{
    public function show(): string
    {
        $form = $this->buildForm();

        return View::render('pages/login', [
            'title' => 'Connexion',
            'form'  => $form->create()
        ]);
    }

    public function submit(): string
    {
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

        // utilisateur introuvable
        if (!$user) {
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

        //  session
        // session
        $_SESSION['user_id'] = (int)$user['id'];
        $_SESSION['role_idrole'] = (int)$user['role_idrole'];
        $_SESSION['user_email'] = $user['email'];

        header('Location: /web-4-heros/incident');
        exit;
    }

    public function logout(): void
    {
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
            ->ajoutInput('email', 'email', [
                'id' => 'email',
                'class' => 'form-control',
                'required' => true
            ])
            ->close()

            ->open('mb-3')
            ->ajoutLabelFor('pwd', 'Mot de passe', ['class' => 'form-label'])
            ->ajoutInput('password', 'pwd', [
                'id' => 'pwd',
                'class' => 'form-control',
                'required' => true
            ])
            ->close()

            ->open('text-center mt-4')
            ->ajoutBouton('Se connecter', ['class' => 'btn btn-primary px-5'])
            ->close()

            ->finForm();

        return $form;
    }
}
