<?php
/** @var \App\Core\User|null $user */
/** @var int $totalUsers */
/** @var int $totalVilles */
/** @var int $interventionsReussies */
/** @var float $noteMoyenne */
/** @var array $interventions */
/** @var array $divListStats */
?>

<body>
<section class="user-body">

    <!-- Sidebar -->
<aside class="sidebar">
    <div class="profile">
        <?php
            $profileImg = !empty($user?->getPictureuser())
                ? $user->getPictureuser()
                : 'defaults.jpg';
        ?>
        <img src="/public/uploads/profile/<?= htmlspecialchars($profileImg) ?>"
             alt="<?= htmlspecialchars($user?->getLastname() ?? 'Utilisateur') ?>"
             width="100" height="100">

        <h3><?= htmlspecialchars(strtoupper($user?->getLastname() ?? 'JOHN JOHN')) ?></h3>
    </div>

    <nav>
        <ul>
            <li><a href="/web-4-heros/incident">Déclarer Incident</a></li>
            <li><a href="/web-4-heros/incidents">Incidents en cours</a></li>
            <li><a href="/web-4-heros/myaccount">Mon compte</a></li>
            <li><a href="/web-4-heros/encyclopedie">Encyclopédie</a></li>

            <!-- Boutons TOUJOURS visibles -->
            <li>
                <a href="/web-4-heros/heroesdashboard" class="btn btn-hero">
                    Dashboard Héros
                </a>
            </li>

            <li>
                <a href="/Daschboard" class="btn btn-admin">
                    Dashboard Admin
                </a>
            </li>

            <!-- Déconnexion -->
            <li>
                <form action="/web-4-heros/logout" method="POST">
                    <button type="submit" class="btn btn-danger">
                        Déconnexion
                    </button>
                </form>
            </li>
        </ul>
    </nav>
</aside>



    <main>

        <!-- Hero -->
        <section class="user-hero">
            <h1>Bonjour <?= htmlspecialchars($user ? $user->getLastname() : 'Maxence') ?></h1>
            <p>Vous êtes protégé par Héros SOS ! La plateforme qui connecte citoyens et super-héros en cas de danger.</p>
        </section>

        <!-- Stats -->
        <section class="user-stats">
            <h2>Interventions</h2>
            <div class="stats-grid">
                <div class="stat-card">
                    <h3><?= htmlspecialchars($interventionsReussies) ?></h3>
                    <p>Interventions réussies</p>
                </div>
                <div class="stat-card">
                    <h3><?= htmlspecialchars($totalVilles) ?></h3>
                    <p>Villes couvertes</p>
                </div>
                <div class="stat-card">
                    <h3><?= htmlspecialchars($totalUsers) ?></h3>
                    <p>Citoyens protégés</p>
                </div>
                <div class="stat-card">
                    <h3><?= htmlspecialchars($noteMoyenne) ?></h3>
                    <p>Note moyenne des héros</p>
                </div>
            </div>
        </section>

        <!-- Interventions -->
        <section class="user-interventions">
            <div class="interventions-layout">

                <!-- Tableau incidents en cours -->
                <div class="interventions-table">
                    <h3>Incidents en cours</h3>
                    <table>
                        <thead>
                            <tr>
                                <th>TYPE</th>
                                <th>LIEU</th>
                                <th>SUPER-VILAIN</th>
                                <th>SUPER-HÉROS</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($interventions as $intervention): ?>
                                <tr>
                                    <td><?= htmlspecialchars($intervention['type'] ?? '—') ?></td>
                                    <td><?= htmlspecialchars($intervention['lieu'] ?? '—') ?></td>
                                    <td><?= htmlspecialchars($intervention['villain'] ?? '—') ?></td>
                                    <td><?= htmlspecialchars($intervention['hero'] ?? '—') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Statistiques dynamiques à droite -->
                <aside class="interventions-stats">
                    <h3>DivList</h3>
                    <ul>
                         <li>Aucune statistique disponible pour le moment</li>
                    </ul>
                </aside>

            </div>
        </section>

    </main>
</section>
</body>
