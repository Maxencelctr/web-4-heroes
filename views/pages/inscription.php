<main class="signup-hero-container">
    <div class="signup-hero-content">

        <h1 class="signup-hero-title"><?= $title ?? 'Inscription' ?></h1>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger signup-hero-alert">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <div class="signup-form-wrapper">
            <?= $form ?>
        </div>


    </div>
</main>
