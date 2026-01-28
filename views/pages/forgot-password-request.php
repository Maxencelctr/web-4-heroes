<main class="hero-forgot-page">
    <div class="hero-forgot-split">

        <div class="hero-forgot-form-side">
            <div class="hero-forgot-box">

                <h1 class="hero-forgot-title"><?= $title ?? 'Mot de passe oublié' ?></h1>

                <div class="hero-forgot-alerts">
                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger text-center"><?= htmlspecialchars($error) ?></div>
                    <?php endif; ?>

                    <?php if (!empty($message)): ?>
                        <div class="alert alert-success text-center"><?= htmlspecialchars($message) ?></div>
                    <?php endif; ?>
                </div>

                <div class="hero-forgot-content">
                    <div class="hero-form-wrapper">
                        <?= $form ?? '' ?>
                    </div>

                    <p class="hero-forgot-note">
                        <span class="asterisk">*</span> Un email vous sera attribué afin de modifier votre mot de passe.
                    </p>

                    <div class="hero-forgot-footer">
                        <a href="/login" class="back-link">Revenir à la connexion</a>
                    </div>
                </div>

            </div>
        </div>

        <div class="hero-forgot-visual-side">
        </div>

    </div>
</main>
