<div class="hero-banner">
    <h2>Répertoire des Héros et Vilains</h2>
    <p>Vous êtes protégé par Heroes SOS. La plateforme qui connecte citoyens et super-héros en cas de danger.</p>
</div>

<div class="container">

    <div class="tabs">
        <button class="tab-btn active" onclick="showTab('heroes')">SUPER HÉROS</button>
        <button class="tab-btn villain" onclick="showTab('villains')">SUPER VILAINS</button>
    </div>

    <div class="search-bar">
        <input
            type="text"
            class="search-input"
            placeholder="Rechercher un héros ou vilain..."
            id="searchInput"
            oninput="filterCards()"
        >
    </div>

    <!-- ================= HEROES ================= -->
    <div id="heroesGrid" class="grid">

        <?php if (!empty($heroes)): ?>
            <?php foreach ($heroes as $hero): ?>

                <?php
                // IMAGE PROFIL (DEVILBOX SAFE)
                $photoFile = !empty($hero['pictureheros'])
                    ? $hero['pictureheros']
                    : 'defaults.jpg';

                // ✅ CHEMIN ABSOLU
                $profileImg = '/public/uploads/profile/' . $photoFile;
                ?>

                <div class="card" data-name="<?= htmlspecialchars($hero['alias']) ?>">

                    <div class="card-header">
                        <img
                            src="<?= htmlspecialchars($profileImg) ?>"
                            alt="Photo de profil de <?= htmlspecialchars($hero['alias']) ?>"
                            class="avatar"
                        >

                        <div class="card-title">
                            <h3><?= htmlspecialchars($hero['alias']) ?></h3>
                        </div>
                    </div>

                    <div class="card-info">
                        <div class="info-row">
                            <span class="info-label">Secteur :</span>
                            <span class="info-value"><?= htmlspecialchars($hero['sector'] ?? 'N/A') ?></span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Spécialité :</span>
                            <span class="info-value"><?= htmlspecialchars($hero['specialty'] ?? 'N/A') ?></span>
                        </div>
                    </div>

                </div>

            <?php endforeach; ?>
        <?php else: ?>
            <p class="no-data">Aucun héros disponible pour le moment.</p>
        <?php endif; ?>

    </div>

    <!-- ================= VILLAINS ================= -->
    <div id="villainsGrid" class="grid hidden">

        <?php if (!empty($villains)): ?>
            <?php foreach ($villains as $villain): ?>

                <?php
                $photoFile = !empty($villain['pictureheros'])
                    ? $villain['pictureheros']
                    : 'defaults.jpg';

                $profileImg = '/public/uploads/profile/' . $photoFile;
                ?>

                <div class="card villain" data-name="<?= htmlspecialchars($villain['alias']) ?>">

                    <div class="card-header">
                        <img
                            src="<?= htmlspecialchars($profileImg) ?>"
                            alt="Photo de profil de <?= htmlspecialchars($villain['alias']) ?>"
                            class="avatar"
                        >

                        <div class="card-title">
                            <h3><?= htmlspecialchars($villain['alias']) ?></h3>
                        </div>
                    </div>

                    <div class="card-info">
                        <div class="info-row">
                            <span class="info-label">Secteur :</span>
                            <span class="info-value"><?= htmlspecialchars($villain['sector'] ?? 'N/A') ?></span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Spécialité :</span>
                            <span class="info-value"><?= htmlspecialchars($villain['specialty'] ?? 'N/A') ?></span>
                        </div>
                    </div>

                </div>

            <?php endforeach; ?>
        <?php else: ?>
            <p class="no-data">Aucun vilain disponible pour le moment.</p>
        <?php endif; ?>

    </div>

</div>