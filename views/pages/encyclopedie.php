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
        <input type="text" class="search-input" placeholder="Rechercher un héros ou vilain..." id="searchInput" oninput="filterCards()">
    </div>

    <!-- HÉROS -->
    <div id="heroesGrid" class="grid">
        <?php if (!empty($heroes)): ?>
            <?php foreach ($heroes as $hero): ?>
                <?php
                    $initials = strtoupper(substr($hero['alias'], 0, 2));
                    $photoFile = !empty($hero['photo_path']) ? $hero['photo_path'] : 'defaults.jpg';
                    $profileImg = '/web-4-heros/public/uploads/profiles/' . $photoFile;
                    $displayName = $hero['name'] ?? $hero['alias'];
                ?>
                <div class="card" data-name="<?= htmlspecialchars($displayName) ?>">
                    <div class="card-header">
                        <img src="<?= htmlspecialchars($profileImg) ?>" alt="<?= htmlspecialchars($displayName) ?>" class="avatar">
                        <div class="card-title">
                            <h3><?= htmlspecialchars($hero['alias']) ?></h3>
                            <p><?= htmlspecialchars($displayName) ?></p>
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

    <!-- VILAINS -->
    <div id="villainsGrid" class="grid hidden">
        <?php if (!empty($villains)): ?>
            <?php foreach ($villains as $villain): ?>
                <?php
                    $initials = strtoupper(substr($villain['name'], 0, 1) . substr($villain['alias'], 0, 1));
                    $photoFile = !empty($villain['photo_path']) ? $villain['photo_path'] : 'defaults.jpg';
                    $profileImg = '/web-4-heros/public/uploads/profiles/' . $photoFile;
                    
                    $displayName = $villain['name'] ?? $villain['alias'];
                ?>
                <div class="card villain" data-name="<?= htmlspecialchars($displayName) ?>">
                    <div class="card-header">
                        <img src="<?= htmlspecialchars($profileImg) ?>" alt="<?= htmlspecialchars($displayName) ?>" class="avatar">
                        <div class="card-title">
                            <h3><?= htmlspecialchars($villain['alias']) ?></h3>
                            <p><?= htmlspecialchars($displayName) ?></p>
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

<script>
function showTab(tab) {
    const heroesGrid = document.getElementById('heroesGrid');
    const villainsGrid = document.getElementById('villainsGrid');
    const buttons = document.querySelectorAll('.tab-btn');

    buttons.forEach(btn => btn.classList.remove('active'));
    
    if (tab === 'heroes') {
        heroesGrid.classList.remove('hidden');
        villainsGrid.classList.add('hidden');
        buttons[0].classList.add('active');
    } else {
        heroesGrid.classList.add('hidden');
        villainsGrid.classList.remove('hidden');
        buttons[1].classList.add('active');
    }
}

function filterCards() {
    const searchInput = document.getElementById('searchInput').value.toLowerCase();
    const cards = document.querySelectorAll('.card');

    cards.forEach(card => {
        const name = card.getAttribute('data-name').toLowerCase();
        if (name.includes(searchInput)) {
            card.style.display = '';
        } else {
            card.style.display = 'none';
        }
    });
}
</script>

<style>
.hidden {
    display: none;
}

.avatar {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 1.2rem;
    object-fit: cover;
}
</style>
