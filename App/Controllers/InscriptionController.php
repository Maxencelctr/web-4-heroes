<?php
namespace App\Controllers;

use App\Core\Form;
use App\Core\View;
use App\Repository\UserRepository;
use App\Core\MailService;

class InscriptionController
{
    /**
     * Affichage du formulaire (GET)
     */
    public function show(): string
    {
        $form = $this->buildForm();

        return View::render('pages/inscription', [
            'title' => 'Inscription',
            'form'  => $form->create()
        ]);
    }

    /**
     * Traitement du formulaire (POST)
     */
    public function submit(): string
    {
        $userRepo = new UserRepository();

        $existingUser = $userRepo->findByEmail($_POST['email']);

        if ($existingUser) {
            // Si l'utilisateur existe, on réaffiche le formulaire avec un message d'erreur
            return View::render('pages/inscription', [
                'title' => 'Inscription',
                'form'  => $this->buildForm()->create(),
                'error' => "Cette adresse email est déjà associée à un compte."
            ]);
        }


        $_POST['pwd'] = password_hash($_POST['pwd'], PASSWORD_DEFAULT);
        $ok = $userRepo->save($_POST);

        $required = [
            'email','pwd','lastname','firstname','gender',
            'birthdate','phone','ville','rue','pays',
            'numrue','codepostal'
        ];

        if (!Form::validate($_POST, $required)) {
            return View::render('pages/inscription', [
                'title' => 'Inscription',
                'form'  => $this->buildForm()->create(),
                'error' => 'Veuillez remplir tous les champs obligatoires.'
            ]);
        }

        //  Hash du mot de passe
        $_POST['pwd'] = password_hash($_POST['pwd'], PASSWORD_DEFAULT);

        //  Valeurs par défaut imposées
        $_POST['role_idrole'] = 3;                  // rôle user
        $_POST['newsletter_subscribers_id'] = 1;    // newsletter par défaut
        $_POST['pictureuser'] = null;               // optionnel

        $userRepo = new UserRepository();
        $ok = $userRepo->save($_POST);

        $userRepo = new UserRepository();
        $ok = $userRepo->save($_POST);

        if (!$ok) {
            return View::render('pages/inscription', [
                'title' => 'Inscription',
                'form'  => $this->buildForm()->create(),
                'error' => "Erreur lors de l'inscription."
            ]);
        }

    // --- DEBUT DE L'AJOUT DU MAIL ---
            $mail = new MailService();
            $sujet = "Bienvenue chez les Héros !";
            $contenu = "
        <h1>Félicitations " . htmlspecialchars($_POST['firstname']) . " !</h1>
        <p>Ton compte a été créé avec succès.</p>
        <p>Tu peux désormais te connecter et signaler des incidents.</p>
    ";


        $mail->sendEmail($_POST['email'], $sujet, $contenu);



        $createdUser = $userRepo->findByEmail($_POST['email']);


        $createdUser = $userRepo->findByEmail($_POST['email']);
        if ($createdUser) {

            if (function_exists('session_regenerate_id')) {
                @session_regenerate_id(true);
            }
            $_SESSION['user_id'] = (int)$createdUser['id'];
            $_SESSION['role_idrole'] = (int)$createdUser['role_idrole'];
            $_SESSION['user_email'] = $createdUser['email'];
        }


        header('Location: /web-4-heros/citoyens');
        exit;

    }


    /**
     * Construction du formulaire Bootstrap
     */
    private function buildForm(): Form
    {
        $form = new Form();

        $form->debutForm('POST', '/web-4-heros/inscription')

            ->open('row g-3')

            ->col('col-md-6')
            ->ajoutLabelFor('firstname', 'Prénom', ['class' => 'form-label'])
            ->ajoutInput('text', 'firstname', ['class' => 'form-control', 'required' => true])
            ->close()

            ->col('col-md-6')
            ->ajoutLabelFor('lastname', 'Nom', ['class' => 'form-label'])
            ->ajoutInput('text', 'lastname', ['class' => 'form-control', 'required' => true])
            ->close()

            ->col('col-md-6')
            ->ajoutLabelFor('email', 'Email', ['class' => 'form-label'])
            ->ajoutInput('email', 'email', ['class' => 'form-control', 'required' => true])
            ->close()

            ->col('col-md-6')
            ->ajoutLabelFor('pwd', 'Mot de passe', ['class' => 'form-label'])
            ->ajoutInput('password', 'pwd', ['class' => 'form-control', 'required' => true])
            ->close()

            ->col('col-md-4')
            ->ajoutLabelFor('gender', 'Genre', ['class' => 'form-label'])
            ->ajoutSelect('gender', [
                'Male' => 'Homme',
                'Femelle' => 'Femme',
                'other' => 'Autre'
            ], ['class' => 'form-select'])
            ->close()

            ->col('col-md-4')
            ->ajoutLabelFor('birthdate', 'Date de naissance', ['class' => 'form-label'])
            ->ajoutInput('date', 'birthdate', ['class' => 'form-control', 'required' => true])
            ->close()

            ->col('col-md-4')
            ->ajoutLabelFor('phone', 'Téléphone', ['class' => 'form-label'])
            ->ajoutInput('text', 'phone', ['class' => 'form-control', 'required' => true])
            ->close()

            ->col('col-md-6')
            ->ajoutLabelFor('ville', 'Ville', ['class' => 'form-label'])
            ->ajoutInput('text', 'ville', ['class' => 'form-control', 'required' => true])
            ->close()

            ->col('col-md-6')
            ->ajoutLabelFor('rue', 'Rue', ['class' => 'form-label'])
            ->ajoutInput('text', 'rue', ['class' => 'form-control', 'required' => true])
            ->close()

            ->col('col-md-4')
            ->ajoutLabelFor('numrue', 'Numéro', ['class' => 'form-label'])
            ->ajoutInput('number', 'numrue', ['class' => 'form-control', 'required' => true])
            ->close()

            ->col('col-md-4')
            ->ajoutLabelFor('codepostal', 'Code postal', ['class' => 'form-label'])
            ->ajoutInput('number', 'codepostal', ['class' => 'form-control', 'required' => true])
            ->close()

            ->col('col-md-4')
            ->ajoutLabelFor('pays', 'Pays', ['class' => 'form-label'])
            ->ajoutInput('text', 'pays', ['class' => 'form-control', 'required' => true])
            ->close()

            ->close() // row

            ->open('text-center mt-4')
            ->ajoutBouton('Créer mon compte', ['class' => 'btn btn-primary px-5'])
            ->close()

            ->finForm();

        return $form;
    }
}
