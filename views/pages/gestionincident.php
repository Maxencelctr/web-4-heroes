<h1><?= htmlspecialchars($title) ?></h1>

<form method="GET" action="">
    <label for="status">Filtrer par statut :</label>
    <select name="status" id="status">
        <option value="">-- Tous --</option>
        <option value="open" <?= ($statusFilter === 'open') ? 'selected' : '' ?>>Open</option>
        <option value="progress" <?= ($statusFilter === 'progress') ? 'selected' : '' ?>>Progress</option>
        <option value="close" <?= ($statusFilter === 'close') ? 'selected' : '' ?>>Close</option>
    </select>
    <button type="submit">Filtrer</button>
</form>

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

                <a href="/web-4-heros/incident-action/edit?id=<?= $incident['id'] ?>">Modifier</a>

                <a href="/web-4-heros/incident-action/delete?id=<?= $incident['id'] ?>"
                   onclick="return confirm('Voulez-vous vraiment supprimer cet incident ?')">
                    Supprimer
                </a>

            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
