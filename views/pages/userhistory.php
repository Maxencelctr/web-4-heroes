


<main class="history-hero-wrapper">
    <div class="history-hero-overlay">

        <div class="history-hero-header">
            <h1 class="history-hero-title">Historique de vos incidents</h1>
        </div>

        <div class="history-hero-table-container">
            <?php if (!empty($incidents)): ?>
                <table class="history-hero-table">
                    <thead>
                    <tr>
                        <th>Description</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Type</th>
                        <th>Lieu</th>
                        <th>Vilain</th>
                        <th>Review</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($incidents as $incident): ?>
                        <tr>
                            <td data-label="Description"><?= htmlspecialchars($incident['description']) ?></td>
                            <td data-label="Date"><?= htmlspecialchars($incident['date']) ?></td>
                            <td data-label="Status">
                                    <span class="status-badge status-<?= strtolower(htmlspecialchars($incident['status'])) ?>">
                                        <?= htmlspecialchars($incident['status']) ?>
                                    </span>
                            </td>
                            <td data-label="Type"><?= htmlspecialchars($incident['type_name'] ?? 'N/A') ?></td>
                            <td data-label="Lieu">
                                <?= htmlspecialchars($incident['pays'] . ' - ' . $incident['city']) ?>
                            </td>
                            <td data-label="Vilain"><?= htmlspecialchars($incident['villain_name'] ?? '-') ?></td>
                            <td data-label="Review" class="review-cell"><?= htmlspecialchars($incident['review'] ?? '-') ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="history-hero-empty">
                    <p>Aucun incident signalé à ce jour, civil. La ville est calme.</p>
                </div>
            <?php endif; ?>
        </div>

    </div>
</main>
