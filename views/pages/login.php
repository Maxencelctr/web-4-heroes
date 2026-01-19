<h1 class="text-center mb-4"><?= $title ?? 'Connexion' ?></h1>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger text-center">
        <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<div class="container" style="max-width: 520px;">
    <?= $form ?? '' ?>
    <div class="text-center mt-3">
        <a href="/web-4-heros/inscription">Créer un compte</a>
    </div>
</div>
