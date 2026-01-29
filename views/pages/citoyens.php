<section class="hero">
        <h1>Bonjour Maxence</h1>
        <p>Vous êtes protégé par Héros SOS ! La plateforme qui connecte citoyens et super-héros en cas de danger.</p>
    </section>
    <section class="stats">
        <div class="stat-card">
            <h2>350</h2>
            <p>Interventions réussies</p>
        </div>
        <div class="stat-card">
            <h2>25</h2>
            <p>Villes couvertes</p>
        </div>
        <div class="stat-card">
            <h2>2500</h2>
            <p>Citoyens protégés</p>
        </div>
        <div class="stat-card">
            <h2>4.8</h2>
            <p>Note moyenne des héros</p>
        </div>
    </section>
    <section class="interventions">
        <h2>Interventions</h2>
        <table>
            <thead>
                <tr>
                    <th>TYPE</th>
                    <th>LIEU</th>
                    <th>SUPER-VILAIN</th>
                    <th>SUPER HÉROS</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Terrorisme</td>
                    <td>Long Island</td>
                    <td>Thanos</td>
                    <td>Mathis K</td>
                </tr>
                <tr>
                    <td>Meurtre</td>
                    <td>Gotham City</td>
                    <td>Le Joker</td>
                    <td>Mathis H</td>
                </tr>
                <tr>
                    <td>Vol</td>
                    <td>Long Beach</td>
                    <td>Inconnu</td>
                    <td>Maxance</td>
                </tr>
                <tr>
                    <td>Invasion</td>
                    <td>Stark Industries</td>
                    <td>Inconnu</td>
                    <td>Mathis H</td>
                </tr>
                <tr>
                    <td>Meurtre</td>
                    <td>Los Angeles</td>
                    <td>Loki</td>
                    <td>Mathis K</td>
                </tr>
            </tbody>
        </table>
        <aside class="divisions">
            <h3>DivList</h3>
            <ul>
                <li>38% - Vols en tout genre</li>
                <li>13% - Actes terroristes</li>
                <li>24% - Invasion & enlèvements</li>
                <li>25% - Meurtres</li>
                <li>294 - Citoyens secourus</li>
                <li>9 - Top Des Meilleurs Super-Héros</li>
                <li>18 - Nombre Héro dans sa ville</li>
                <li>4 - Ranx ennemis</li>
            </ul>
        </aside>
    </section>
    <aside class="sidebar">
        <div class="profile">
            <?php
                $profileImg = !empty($user?->getPictureuser())
                    ? $user->getPictureuser()
                    : 'defaults.jpg';
            ?>
            <img src="/public/uploads/profile/<?= htmlspecialchars($profileImg) ?>" 
                 alt="<?= htmlspecialchars($user?->getLastname() ?? 'Profil') ?>">
            <h3><?= htmlspecialchars(strtoupper($user?->getLastname() ?? 'UTILISATEUR')) ?></h3>
        </div>

        <nav class="sidebar-nav">
            <ul>
                <li><a href="#declarations">Mes déclarations</a></li>
                <li><a href="#declarer">Déclarer un incident</a></li>
                <li><a href="#incidents">Incidents en cours</a></li>
                <li><a href="#mon-compte">Mon compte</a></li>
                <li><a href="#encyclopedie">Encyclopédie</a></li>
            </ul>
        </nav>
    </aside>
