<div class="container mt-5">
    <h1 class="text-center mb-5">🎬 Le Cinéma des Héros</h1>

    <div class="row">
        <?php if (!empty($movies)): ?>
            <?php foreach ($movies as $movie): ?>
                <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                    <div class="card h-100 shadow border-0 overflow-hidden">
                        <?php if ($movie['poster_path']): ?>
                            <img src="https://image.tmdb.org/t/p/w500<?= $movie['poster_path'] ?>"
                                 class="card-img-top"
                                 alt="<?= htmlspecialchars($movie['title']) ?>">
                        <?php else: ?>
                            <img src="https://via.placeholder.com/500x750?text=Image+Indisponible"
                                 class="card-img-top" alt="Indisponible">
                        <?php endif; ?>

                        <div class="card-body bg-dark text-white">
                            <h5 class="card-title fs-6"><?= htmlspecialchars($movie['title']) ?></h5>
                            <p class="card-text small text-warning">
                                ⭐ <?= $movie['vote_average'] ?>/10
                            </p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="alert alert-info">Aucun film trouvé pour le moment.</div>
        <?php endif; ?>
    </div>
</div>