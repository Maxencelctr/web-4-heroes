<h1><?= htmlspecialchars($title) ?></h1>

<?php if (empty($incidents)): ?>
    <p>Aucun incident trouvé.</p>
<?php else: ?>
    <ul>
        <?php foreach ($incidents as $incident): ?>
            <li>
                <?= htmlspecialchars($incident['description']) ?>
                — <?= htmlspecialchars($incident['date']) ?>
                — <?= htmlspecialchars($incident['priority']) ?>
                — <?= htmlspecialchars($incident['status']) ?>
                — <?= htmlspecialchars($incident['pays']) ?>
                — <?= htmlspecialchars($incident['city']) ?>
                — <?= htmlspecialchars($incident['rue']) ?>
                — <?= htmlspecialchars($incident['numrue']) ?>
                — Type : <?= htmlspecialchars($incident['type_name']) ?>
                — Utilisateur : <?= htmlspecialchars($incident['user_name']) ?>
                — Vilain : <?= htmlspecialchars($incident['villain_name'] ?? 'Aucun') ?>

                <a href="/incident-action/edit/<?= $incident['id'] ?>">Modifier</a>
                <a href="/incident-action/delete/<?= $incident['id'] ?>"
                   onclick="return confirm('Voulez-vous vraiment supprimer cet incident ?')">Supprimer</a>

            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
