
<main class="account-clean-wrapper">
    <div class="account-clean-content">
        <h1 class="account-clean-title"><?= isset($title) ? htmlspecialchars($title, ENT_QUOTES, 'UTF-8') : 'Mon compte' ?></h1>

        <?php if (!empty($success) || !empty($error)): ?>
            <div class="account-clean-alerts">
                <?php if (!empty($success)): ?>
                    <div class="alert alert-success"><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></div>
                <?php endif; ?>
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <div class="account-clean-form-wrapper">
            <?= isset($form) ? $form : '' ?>
        </div>
    </div>
</main>
