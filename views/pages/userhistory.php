


<section class="d-flex flex-column justify-content-center">

    <div class="d-flex  justify-content-center">
        <h1 class="p-5">Historique de vos incidents</h1>
    </div>

   <div class="d-flex  justify-content-center p-5">
<?php if (!empty($incidents)): ?>
    <table>
        <thead>
        <tr>
            <th class="p-3">Description</th>
            <th class="p-3">Date</th>
            <th class="p-3">Status</th>
            <th class="p-3">Type</th>
            <th class="p-3">Lieu</th>
            <th class="p-3">Vilain</th>
            <th class="p-3">Review</th>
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

                <!-- ICI ON AFFICHE LA REVIEW -->
                <td><?= htmlspecialchars($incident['review'] ?? '-') ?></td>

            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <p>Aucun incident signalé.</p>
<?php endif; ?>
   </div>
</section>
