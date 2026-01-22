<h1 class="text-center mb-4"><?= $title ?? 'Mot de passe oublié' ?></h1>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger text-center">
        <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<?php if (!empty($message)): ?>
    <div class="alert alert-success text-center">
        <?= htmlspecialchars($message) ?>
    </div>
<?php endif; ?>

<div class="container" style="max-width: 520px;">
    <p class="text-muted text-center mb-4">
        Saisissez votre adresse email. Nous vous enverrons un lien pour réinitialiser votre mot de passe.
    </p>

    <?= $form ?? '' ?>

    <div class="text-center mt-3">
        <a href="/web-4-heros/login">Retour à la connexion</a>
    </div>
</div>
