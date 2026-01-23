<h1 class="text-center mb-4"><?= $title ?? 'Connexion' ?></h1>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger text-center">
        <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<?php if (isset($_GET['success']) && $_GET['success'] !== ''): ?>
    <div class="alert alert-success text-center">
        <?= htmlspecialchars($_GET['success']) ?>
    </div>
<?php endif; ?>

<?php if (isset($_GET['message']) && $_GET['message'] !== ''): ?>
    <div class="alert alert-info text-center">
        <?= htmlspecialchars($_GET['message']) ?>
    </div>
<?php endif; ?>

<div class="container" style="max-width: 520px;">
    <?= $form ?? '' ?>
    <div class="text-center mt-3">
        <a href="/web-4-heros/inscription">Créer un compte</a>
        <a href="/web-4-heros/forgot-password">Mot de passe oublié</a>
    </div>
</div>
