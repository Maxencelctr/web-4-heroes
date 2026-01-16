<?php
use App\Core\Form;
$form = new Form();

$form->debutForm('post', '/web-4-heros/login')
    ->ajoutLabelFor('email', 'Email')
    ->ajoutInput('email', 'email', ['required' => true, 'class' => 'form-control'])
    ->ajoutLabelFor('password', 'Mot de passe')
    ->ajoutInput('password', 'password', ['required' => true, 'class' => 'form-control'])
    ->ajoutBouton('Se connecter', ['class' => 'btn btn-primary', 'type' => 'submit'])
    ->finForm();
?>

<div class="container">
    <h1>Connexion</h1>
    <?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>
    <?= $form->create() ?>
    <p><a href="/web-4-heros/password_reset">Mot de passe oublié ?</a></p>
</div>
