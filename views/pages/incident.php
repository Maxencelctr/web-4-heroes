<main class="incident-hero-wrapper">
    <div class="incident-hero-content">

        <h1 class="incident-hero-title"><?= htmlspecialchars($title) ?></h1>

        <?php if (!empty($error)): ?>
            <div class="incident-hero-alerts">
                <p class="alert alert-danger text-center"><?= htmlspecialchars($error) ?></p>
            </div>
        <?php endif; ?>

        <div class="incident-form-container">
            <?= $form ?>
        </div>

    </div>
</main>
