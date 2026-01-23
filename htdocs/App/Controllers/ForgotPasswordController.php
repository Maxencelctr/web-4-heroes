<?php

namespace App\Controllers;

use App\Core\Form;
use App\Core\View;
use App\Core\MailService;
use App\Repository\UserRepository;

class ForgotPasswordController
{
    /**
     * ÉTAPE 1 : Afficher le formulaire de demande (Saisie de l'email)
     */
    public function request(): string
    {
        $form = new Form();
        $form->debutForm('POST', '/web-4-heros/forgot-password')
            ->ajoutLabelFor('email', 'Votre adresse Email', ['class' => 'form-label'])
            ->ajoutInput('email', 'email', ['class' => 'form-control mb-3', 'required' => true])
            ->open('text-center')
            ->ajoutBouton('Envoyer le lien de récupération', ['class' => 'btn btn-primary px-4'])
            ->close()
            ->finForm();

        return View::render('pages/forgot-password-request', [
            'title' => 'Mot de passe oublié',
            'form'  => $form->create()
        ]);
    }

    /**
     * ÉTAPE 2 : Traiter la demande et envoyer l'email avec le jeton (token)
     */
    public function sendEmail(): void
    {
        $email = $_POST['email'] ?? '';
        $userRepo = new UserRepository();
        $user = $userRepo->findByEmail($email);

        if ($user) {
            // Génération d'un jeton aléatoire sécurisé
            $token = bin2hex(random_bytes(32));

            // Sauvegarde du jeton en BDD (expire après 1h)
            $userRepo->saveResetToken($email, $token);

            // Envoi de l'email via ton MailService
            $mail = new MailService();
            $link = "http://localhost/web-4-heros/reset-password?token=" . $token;

            $subject = "Réinitialisation de votre mot de passe - Web 4 Heros";
            $body = "
                <h1>Demande de nouveau mot de passe</h1>
                <p>Bonjour, vous avez demandé à réinitialiser votre mot de passe.</p>
                <p>Cliquez sur le bouton ci-dessous pour choisir un nouveau mot de passe (ce lien expire dans 1 heure) :</p>
                <a href='$link' style='display:inline-block; padding:12px 25px; background-color:#0d6efd; color:white; text-decoration:none; border-radius:5px;'>Réinitialiser mon mot de passe</a>
                <p>Si vous n'êtes pas à l'origine de cette demande, ignorez cet email.</p>
            ";

            $mail->sendEmail($email, $subject, $body);
        }

        // Par sécurité, on affiche le même message que l'email existe ou non
        header('Location: /web-4-heros/login?message=Si cet email existe, un lien de récupération a été envoyé.');
        exit;
    }

    /**
     * ÉTAPE 3 : Afficher le formulaire de nouveau mot de passe (via le lien du mail)
     */
    public function resetForm(): string
    {
        $token = $_GET['token'] ?? '';
        $userRepo = new UserRepository();

        // Vérification de la validité du jeton
        $user = $userRepo->getUserByToken($token);

        if (!$user) {
            // Si le jeton est faux ou expiré, retour à la connexion avec erreur
            return View::render('pages/login', [
                'title' => 'Connexion',
                'error' => 'Le lien de récupération est invalide ou a expiré.'
            ]);
        }

        // Construction du formulaire de saisie finale
        $form = new Form();
        $form->debutForm('POST', '/web-4-heros/reset-password')
            // Champ caché pour transmettre le jeton lors du POST
            ->ajoutInput('hidden', 'token', ['value' => $token])

            ->ajoutLabelFor('pwd', 'Nouveau mot de passe', ['class' => 'form-label'])
            ->ajoutInput('password', 'pwd', ['class' => 'form-control mb-3', 'required' => true])

            ->ajoutLabelFor('pwd_confirm', 'Confirmez le nouveau mot de passe', ['class' => 'form-label'])
            ->ajoutInput('password', 'pwd_confirm', ['class' => 'form-control mb-3', 'required' => true])

            ->open('text-center')
            ->ajoutBouton('Mettre à jour mon mot de passe', ['class' => 'btn btn-success px-4'])
            ->close()
            ->finForm();

        return View::render('pages/reset-password-form', [
            'title' => 'Changement de mot de passe',
            'form'  => $form->create()
        ]);
    }

    /**
     * ÉTAPE 4 : Enregistrer le nouveau mot de passe en base de données
     */
    public function updatePassword(): void
    {
        $token = $_POST['token'] ?? '';
        $pwd = $_POST['pwd'] ?? '';
        $pwdConfirm = $_POST['pwd_confirm'] ?? '';

        // 1. Vérification de la correspondance des mots de passe
        if ($pwd !== $pwdConfirm) {
            header("Location: /web-4-heros/reset-password?token=$token&error=Les mots de passe ne sont pas identiques.");
            exit;
        }

        $userRepo = new UserRepository();
        $user = $userRepo->getUserByToken($token);

        if ($user) {
            // 2. Hashage sécurisé
            $hashedPwd = password_hash($pwd, PASSWORD_DEFAULT);

            // 3. Mise à jour finale et suppression du jeton utilisé
            $userRepo->updateUserPassword($user['id'], $hashedPwd);

            header('Location: /web-4-heros/login?success=Votre mot de passe a été mis à jour avec succès.');
            exit;
        }

        header('Location: /web-4-heros/login?error=Une erreur est survenue lors de la mise à jour.');
        exit;
    }
}