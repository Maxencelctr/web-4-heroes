<main class="hero-login-container">
    <div class="hero-visual-side">
        <div class="hero-visual-overlay"></div>
    </div>

    <div class="hero-form-side">
        <div class="hero-form-card">

            <h1 class="hero-title"><?= $title ?? 'Connexion' ?></h1>

            <div class="hero-alerts-container">
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger text-center shadow-sm">
                        <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>

                <?php if (isset($_GET['success']) && $_GET['success'] !== ''): ?>
                    <div class="alert alert-success text-center shadow-sm">
                        <?= htmlspecialchars($_GET['success']) ?>
                    </div>
                <?php endif; ?>

                <?php if (isset($_GET['message']) && $_GET['message'] !== ''): ?>
                    <div class="alert alert-info text-center shadow-sm">
                        <?= htmlspecialchars($_GET['message']) ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="hero-form-body">
                <?= $form ?? '' ?>
            </div>

            <div class="hero-form-footer">
                <p>Vous n'êtes pas encore protégé ? <a href="/web-4-heros/inscription">Inscrivez-vous !</a></p>
                <a href="/web-4-heros/forgot-password" class="forgot-link">Mot de passe oublié ?</a>
            </div>

        </div>
    </div>
</main>
