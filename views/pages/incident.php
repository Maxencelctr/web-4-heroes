<?php if (!empty($error)): ?>
    <p class="text-danger"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>


<div class="container mt-5">
    <h1 class="mb-4">Signaler un incident</h1>
    <?= $form ?>
</div>
