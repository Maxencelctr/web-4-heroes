<section class="p-5">
<h1 class="text-center mb-4"><?= $title ?? 'Inscription' ?></h1>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger text-center"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<?= $form ?>
</section>
