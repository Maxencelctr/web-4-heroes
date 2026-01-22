<?php
?>
<h1><?= htmlspecialchars($title ?? 'Accueil') ?></h1>

<p>Bienvenue sur Web-4-Heros</p>
<div class="p-4"><a href="/web-4-heros/login" class="d-block">Se connecter</a></div>
<div class="p-4"><a href="/web-4-heros/inscription" class="d-block">S'inscrire</a></div>

<h2 class="mt-5">Nos super-héros</h2>

<?php if (!empty($heroes)): ?>
    <div class="hero-carousel">
        <?php foreach ($heroes as $hero): ?>
            <div class="hero-card">
                <img
                    src="/web-4-heros/public/images/heroes/<?= htmlspecialchars($hero['pictureheros']) ?>"
                    alt="<?= htmlspecialchars($hero['alias']) ?>"
                >

                <h3><?= htmlspecialchars($hero['alias']) ?></h3>

                <p><?= htmlspecialchars($hero['description']) ?></p>

                <?php if (!empty($hero['specialty'])): ?>
                    <span><?= htmlspecialchars($hero['specialty']) ?></span>
                <?php endif; ?>

                <?php if (!empty($hero['sector'])): ?>
                    <span><?= htmlspecialchars($hero['sector']) ?></span>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <p>Aucun super-héros disponible pour le moment.</p>
<?php endif; ?>
