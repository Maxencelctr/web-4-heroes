<?php
/** @var \App\Core\User|null $user */
?>

<h1>Mon Profil</h1>

<?php if ($user): ?>
    <p><strong>Nom :</strong> <?= htmlspecialchars($user->getLastname()) ?></p>
    <p><strong>Email :</strong> <?= htmlspecialchars($user->getEmail()) ?></p>
    <p><strong>Téléphone :</strong> <?= htmlspecialchars($user->getPhone()) ?></p>

    <p><strong>Adresse :</strong>
        <?= htmlspecialchars((string)$user->getNumrue()) ?>
        <?= htmlspecialchars($user->getRue()) ?>,
        <?= htmlspecialchars((string)$user->getCodepostal()) ?>
        <?= htmlspecialchars($user->getVille()) ?>,
        <?= htmlspecialchars($user->getPays()) ?>
    </p>

    <a href="/web-4-heros/myaccount">changer info</a>

    <a href="/web-4-heros/userhistory">Historique insident</a>

    <form action="/web-4-heros/logout" method="POST">
        <button type="submit" class="btn btn-danger">Déconnexion</button>
    </form>

    <?php
    $id = $user->getId();
    ?>

    <?php if (in_array($id, [1, 2], true)): ?>
        <a href="/web-4-heros/heroesdashboard" class="btn btn-hero">Accès Hero</a>
    <?php endif; ?>

    <?php if ($id === 1): ?>
        <a href="/web-4-heros/Daschboard" class="btn btn-admin">Accès Admin</a>
    <?php endif; ?>

<?php else: ?>
    <p>Utilisateur introuvable.</p>
<?php endif; ?>
