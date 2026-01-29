<div class="container py-5">
    <h1 class="text-center mb-4"><?= htmlspecialchars($title) ?></h1>

    <!-- Formulaire de filtre par statut -->
    <div class="row justify-content-center mb-5">
        <div class="col-md-6">
            <form method="GET" action="" class="d-flex gap-2">
                <select name="status" id="status" class="form-select">
                    <option value="">-- Tous --</option>
                    <option value="open" <?= ($statusFilter === 'open') ? 'selected' : '' ?>>Open</option>
                    <option value="progress" <?= ($statusFilter === 'progress') ? 'selected' : '' ?>>Progress</option>
                    <option value="close" <?= ($statusFilter === 'close') ? 'selected' : '' ?>>Close</option>
                </select>
                <button type="submit" class="btn btn-primary">Filtrer</button>
            </form>
        </div>
    </div>

    <!-- Liste des incidents -->
    <?php if (empty($incidents)): ?>
        <p class="text-center fs-5">Aucun incident trouvé.</p>
    <?php else: ?>
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            <?php foreach ($incidents as $incident): ?>
                <div class="col">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($incident['description']) ?></h5>
                            <p class="card-text mb-1"><strong>Date :</strong> <?= htmlspecialchars($incident['date']) ?></p>
                            <p class="card-text mb-1"><strong>Priorité :</strong> <?= htmlspecialchars($incident['priority']) ?></p>
                            <p class="card-text mb-1"><strong>Statut :</strong> <?= htmlspecialchars($incident['status']) ?></p>
                            <p class="card-text mb-1"><strong>Adresse :</strong> <?= htmlspecialchars($incident['rue']) ?> <?= htmlspecialchars($incident['numrue']) ?>, <?= htmlspecialchars($incident['city']) ?>, <?= htmlspecialchars($incident['pays']) ?></p>
                            <p class="card-text mb-1"><strong>Type :</strong> <?= htmlspecialchars($incident['type_name']) ?></p>
                            <p class="card-text mb-1"><strong>Utilisateur :</strong> <?= htmlspecialchars($incident['user_name']) ?></p>
                            <p class="card-text"><strong>Vilain :</strong> <?= htmlspecialchars($incident['villain_name'] ?? 'Aucun') ?></p>
                        </div>
                        <div class="card-footer d-flex justify-content-between bg-white border-0">
                            <a href="/incident-action/edit?id=<?= $incident['id'] ?>" class="btn btn-warning btn-sm">Modifier</a>
                            <a href="/incident-action/delete?id=<?= $incident['id'] ?>"
                               onclick="return confirm('Voulez-vous vraiment supprimer cet incident ?')"
                               class="btn btn-danger btn-sm">Supprimer</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
