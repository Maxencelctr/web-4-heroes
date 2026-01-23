<div class="container mt-5">
    <h1 class="mb-4"><?= htmlspecialchars($title) ?></h1>

    <?php if (!empty($error)): ?>
        <p class="text-danger"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <?= $form ?>  <!-- ici ton objet Form génère <form>...</form> -->
</div>
