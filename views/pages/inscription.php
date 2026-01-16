<?php
use App\Core\Form;

// 1. On instancie la classe
$form = new Form();

// 2. On construit le formulaire
$form->debutForm('post', '/web-4-heros/inscription', ['class' => 'registration-form'])

        // Section Identité
        ->ajoutLabelFor('gender', 'Civilité')
        ->ajoutSelect('gender', [
                'Male' => 'Monsieur',
                'Femelle' => 'Madame',
                'other' => 'Autre'
        ], ['id' => 'gender', 'class' => 'form-control', 'required' => true])

        ->ajoutLabelFor('firstname', 'Prénom')
        ->ajoutInput('text', 'firstname', ['id' => 'firstname', 'class' => 'form-control', 'required' => true])

        ->ajoutLabelFor('lastname', 'Nom')
        ->ajoutInput('text', 'lastname', ['id' => 'lastname', 'class' => 'form-control', 'required' => true])

        ->ajoutLabelFor('birthdate', 'Date de naissance')
        ->ajoutInput('date', 'birthdate', ['id' => 'birthdate', 'class' => 'form-control', 'required' => true])

        // Section Connexion
        ->ajoutLabelFor('email', 'Email')
        ->ajoutInput('email', 'email', ['id' => 'email', 'class' => 'form-control', 'required' => true])

        ->ajoutLabelFor('password', 'Mot de passe')
        ->ajoutInput('password', 'password', ['id' => 'password', 'class' => 'form-control', 'required' => true])

        // Section Coordonnées
        ->ajoutLabelFor('phone', 'Téléphone')
        ->ajoutInput('tel', 'phone', ['id' => 'phone', 'class' => 'form-control'])

        ->ajoutLabelFor('numrue', 'N° de rue')
        ->ajoutInput('number', 'numrue', ['id' => 'numrue', 'class' => 'form-control'])

        ->ajoutLabelFor('rue', 'Rue')
        ->ajoutInput('text', 'rue', ['id' => 'rue', 'class' => 'form-control'])

        ->ajoutLabelFor('codepostal', 'Code Postal')
        ->ajoutInput('text', 'codepostal', ['id' => 'codepostal', 'class' => 'form-control', 'maxlength' => '5'])

        ->ajoutLabelFor('ville', 'Ville')
        ->ajoutInput('text', 'ville', ['id' => 'ville', 'class' => 'form-control'])

        ->ajoutLabelFor('pays', 'Pays')
        ->ajoutInput('text', 'pays', ['id' => 'pays', 'class' => 'form-control', 'value' => 'France'])

        // Bouton de validation
        ->ajoutBouton('S\'inscrire', ['class' => 'btn btn-primary'])

        ->finForm();

// 3. On affiche le formulaire généré
?>

<div class="container">
    <h1>Inscription</h1>
    <?php echo $form->create(); ?>
</div>