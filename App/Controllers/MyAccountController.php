<?php
namespace App\Controllers;

use App\Core\Form;
use App\Core\View;

class MyAccountController
{
    public function index(): string
    {
        // Simulation utilisateur (plus tard : BDD / Session)
        $user = [
            'lastname'   => 'Dupont',
            'firstname'  => 'Jean',
            'gender'     => 'homme',
            'birthday'   => '1990-05-15',
            'email'      => 'jean.dupont@email.fr',
            'phone'      => '0612345678',
            'numrue'     => '123',
            'rue'        => 'Rue de la République',
            'complement' => 'Bâtiment A, Appt 42',
            'codepostal' => '75001',
            'ville'      => 'Paris',
            'pays'       => 'France',
            'newsletter' => 'activer'
        ];

        $form = new Form();

        $form
            ->debutForm('post', '/my-account/update', [
                'enctype' => 'multipart/form-data'
            ])

            // ----- INFOS NON MODIFIABLES -----
            ->ajoutLabelFor('lastname', 'Nom')
            ->ajoutInput('text', 'lastname', [
                'value' => $user['lastname'],
                'disabled' => true
            ])

            ->ajoutLabelFor('firstname', 'Prénom')
            ->ajoutInput('text', 'firstname', [
                'value' => $user['firstname'],
                'disabled' => true
            ])

            ->ajoutLabelFor('gender', 'Genre')
            ->ajoutSelect('gender', [
                'homme' => 'Homme',
                'femme' => 'Femme',
                'autre' => 'Autre'
            ], [
                'disabled' => true
            ])

            ->ajoutLabelFor('birthday', 'Date de naissance')
            ->ajoutInput('date', 'birthday', [
                'value' => $user['birthday'],
                'disabled' => true
            ])

            // ----- INFOS MODIFIABLES -----
            ->ajoutLabelFor('email', 'Adresse email')
            ->ajoutInput('email', 'email', [
                'value' => $user['email'],
                'required' => true
            ])

            ->ajoutLabelFor('phone', 'Téléphone')
            ->ajoutInput('tel', 'phone', [
                'value' => $user['phone']
            ])

            // ----- ADRESSE -----
            ->ajoutLabelFor('numrue', 'Numéro de rue')
            ->ajoutInput('text', 'numrue', ['value' => $user['numrue']])

            ->ajoutLabelFor('rue', 'Rue')
            ->ajoutInput('text', 'rue', ['value' => $user['rue']])

            ->ajoutLabelFor('complement', 'Complément')
            ->ajoutInput('text', 'complement', [
                'value' => $user['complement'],
                'placeholder' => 'Optionnel'
            ])

            ->ajoutLabelFor('codepostal', 'Code postal')
            ->ajoutInput('text', 'codepostal', ['value' => $user['codepostal']])

            ->ajoutLabelFor('ville', 'Ville')
            ->ajoutInput('text', 'ville', ['value' => $user['ville']])

            ->ajoutLabelFor('pays', 'Pays')
            ->ajoutInput('text', 'pays', ['value' => $user['pays']])

            // ----- PHOTO -----
            ->ajoutLabelFor('photo', 'Changer la photo de profil')
            ->ajoutInput('file', 'photo', [
                'accept' => 'image/*'
            ])

            // ----- PRÉFÉRENCES -----
            ->ajoutLabelFor('newsletter', 'Newsletter')
            ->ajoutSelect('newsletter', [
                'activer' => 'Activée',
                'desactiver' => 'Désactivée'
            ])

            // ----- ACTIONS -----
            ->ajoutBouton('Enregistrer les modifications', [
                'type' => 'submit'
            ])
            ->ajoutBouton('Annuler', [
                'type' => 'reset'
            ])

            ->finForm();

        return View::render('pages/myaccount', [
            'title' => 'Mon compte',
            'form'  => $form->create()
        ]);
    }
}
