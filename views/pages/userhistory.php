<?php
/** @var \App\Core\User $user */
/** @var array $incidents */
?>

<h1>Historique des incidents de <?= htmlspecialchars($user->getFirstname()) ?></h1>

<?php if (empty($incidents)): ?>
    <p>Aucun incident trouvé.</p>
<?php else: ?>
    <ul>
        <?php foreach ($incidents as $incident): ?>
            <li>
                <strong><?= htmlspecialchars($incident['description']) ?></strong>
                — <?= htmlspecialchars($incident['date']) ?>
                — Priorité : <?= htmlspecialchars($incident['priority']) ?>
                — Statut : <?= htmlspecialchars($incident['status']) ?>
                — Ville : <?= htmlspecialchars($incident['city']) ?>
                — Pays : <?= htmlspecialchars($incident['pays']) ?>
                — Rue : <?= htmlspecialchars($incident['rue']) ?>
                — N° : <?= htmlspecialchars($incident['numrue']) ?>
                — Type : <?= htmlspecialchars($incident['type_name']) ?>
                — Vilain : <?= htmlspecialchars($incident['villain_name'] ?? 'Aucun') ?>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
