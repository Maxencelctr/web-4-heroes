<h1><?= htmlspecialchars($title) ?></h1>

<form method="GET">
    <label for="priority">Filtrer par priorité :</label>
    <select name="priority" id="priority">
        <option value="">-- Toutes --</option>
        <option value="Low"  <?= ($priorityFilter === 'Low')  ? 'selected' : '' ?>>Low</option>
        <option value="Mid"  <?= ($priorityFilter === 'Mid')  ? 'selected' : '' ?>>Mid</option>
        <option value="High" <?= ($priorityFilter === 'High') ? 'selected' : '' ?>>High</option>
    </select>

    <button type="submit">Filtrer</button>
</form>

<?php if (empty($incidents)): ?>
    <p>Aucun incident trouvé.</p>
<?php else: ?>
    <ul>
        <?php foreach ($incidents as $incident): ?>
            <li>
                <strong><?= htmlspecialchars($incident['description']) ?></strong><br>
                <?= htmlspecialchars($incident['date']) ?><br>
                Priorité : <?= htmlspecialchars($incident['priority']) ?><br>
                Statut : <?= htmlspecialchars($incident['status']) ?><br>
                <?= htmlspecialchars($incident['pays']) ?>,
                <?= htmlspecialchars($incident['city']) ?>,
                <?= htmlspecialchars($incident['rue']) ?> <?= htmlspecialchars($incident['numrue']) ?><br>
                Type : <?= htmlspecialchars($incident['type_name']) ?><br>
                Utilisateur : <?= htmlspecialchars($incident['user_name']) ?><br>
                Vilain : <?= htmlspecialchars($incident['villain_name'] ?? 'Aucun') ?><br>

                <a href="/web-4-heros/gestionincident/take?id=<?= $incident['id'] ?>">Prendre l'incident</a>

            </li>
            <hr>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
