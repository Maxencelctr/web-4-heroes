<h1><?= htmlspecialchars($title) ?></h1>

<?php
// Filtrer uniquement les interventions dont l'incident est "progress"
$filteredInterventions = array_filter($interventions, fn($iv) => ($iv['incident_status'] ?? '') === 'progress');
?>

<?php if (empty($filteredInterventions)): ?>
    <p>Aucune intervention en cours.</p>
<?php else: ?>
    <table>
        <thead>
        <tr>
            <th>Incident</th>
            <th>Utilisateur</th>
            <th>Vilain</th>
            <th>Status</th>
            <th>Date ouverture</th>
            <th>Date fermeture</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($filteredInterventions as $iv): ?>
            <tr>
                <td>
                    <?= htmlspecialchars($iv['incident_description'] ?? '-') ?>
                    — <?= htmlspecialchars($iv['incident_date'] ?? '-') ?>
                    — Priorité : <?= htmlspecialchars($iv['priority'] ?? '-') ?>
                    — <?= htmlspecialchars($iv['incident_status'] ?? '-') ?>
                    — <?= htmlspecialchars($iv['pays'] ?? '-') ?>,
                    <?= htmlspecialchars($iv['city'] ?? '-') ?>
                    — <?= htmlspecialchars($iv['rue'] ?? '-') ?>
                    <?= htmlspecialchars($iv['numrue'] ?? '-') ?>
                    — Type : <?= htmlspecialchars($iv['type_name'] ?? '-') ?>
                </td>

                <td><?= htmlspecialchars($iv['user_name'] ?? '-') ?></td>
                <td><?= htmlspecialchars($iv['villain_name'] ?? 'Aucun') ?></td>
                <td><?= htmlspecialchars($iv['intervention_status'] ?? '-') ?></td>
                <td><?= htmlspecialchars($iv['date_open'] ?? '-') ?></td>
                <td><?= htmlspecialchars($iv['date_close'] ?? '-') ?></td>
                <td>
                    <a href="/web-4-heros/review?id=<?= (int)$iv['intervention_id'] ?>">Review & Close</a>
                </td>

            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
