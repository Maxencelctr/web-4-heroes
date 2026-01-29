<main class="directory-main-wrapper">
    <div class="directory-hero-banner">
        <h2 class="directory-main-title">Répertoire des Héros et Vilains</h2>
        <p class="directory-main-subtitle">Vous êtes protégé par Heroes SOS. La plateforme qui connecte citoyens et super-héros en cas de danger.</p>
    </div>

    <div class="directory-container">
        <div class="directory-tabs-wrapper">
            <button class="directory-tab-btn directory-btn-hero active" onclick="showTab('heroes')">Super héros</button>
            <button class="directory-tab-btn directory-btn-villain" onclick="showTab('villains')">Super vilain</button>
        </div>

        <div class="directory-search-wrapper">
            <input type="text" class="directory-search-field" placeholder="Rechercher un héros ou vilain..." id="searchInput" oninput="filterCards()">
        </div>

        <div id="heroesGrid" class="directory-grid">
            <div class="directory-card directory-card-hero">
                <div class="directory-card-header">
                    <img src="..." class="directory-avatar" alt="Avatar">
                    <div class="directory-card-title-group">
                        <h3 class="directory-alias">Super héros 1</h3>
                    </div>
                </div>
                <div class="directory-card-info">
                    <div class="directory-info-row">
                        <span class="directory-info-label">Ville</span>
                    </div>
                    <div class="directory-info-row">
                        <span class="directory-info-label">Interventions</span>
                    </div>
                    <div class="directory-info-row">
                        <span class="directory-info-label">Spécialité</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
