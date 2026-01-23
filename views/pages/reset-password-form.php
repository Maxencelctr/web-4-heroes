<h1 class="text-center mb-4"><?= $title ?? 'Réinitialisation' ?></h1>

<?php if (isset($_GET['error'])): ?>
    <div class="alert alert-danger text-center">
        <?= htmlspecialchars($_GET['error']) ?>
    </div>
<?php endif; ?>

<div class="container" style="max-width: 520px;">
    <?= $form ?? '' ?>
</div>