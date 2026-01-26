<h1>Historique de vos incidents</h1>

<?php if (!empty($incidents)): ?>
    <table>
        <thead>
        <tr>
            <th>Description</th>
            <th>Date</th>
            <th>Status</th>
            <th>Type</th>
            <th>Lieu</th>
            <th>Vilain</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($incidents as $incident): ?>
            <tr>
                <td><?= htmlspecialchars($incident['description']) ?></td>
                <td><?= htmlspecialchars($incident['date']) ?></td>
                <td><?= htmlspecialchars($incident['status']) ?></td>
                <td><?= htmlspecialchars($incident['type_name'] ?? 'N/A') ?></td>
                <td>
                    <?= htmlspecialchars(
                            $incident['pays'] . ' - ' .
                            $incident['city'] . ' - ' .
                            $incident['rue'] . ' ' .
                            $incident['numrue']
                    ) ?>
                </td>
                <td><?= htmlspecialchars($incident['villain_name'] ?? 'N/A') ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <p>Aucun incident signalé.</p>
<?php endif; ?>
