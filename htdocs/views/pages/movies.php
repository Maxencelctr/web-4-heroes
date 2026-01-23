<div class="container">
    <h1><?= $title ?></h1>
    <div class="grid">
        <?php foreach ($movies as $movie): ?>
            <div class="card">
                <?php
                // Base URL obligatoire pour les images TMDb
                $posterUrl = "https://image.tmdb.org/t/p/w500" . $movie['poster_path'];
                ?>
                <img src="<?= $posterUrl ?>" alt="<?= htmlspecialchars($movie['title']) ?>">

                <div class="card-title">
                    <h3><?= htmlspecialchars($movie['title']) ?></h3>
                    <p>Note : <?= $movie['vote_average'] ?>/10</p>
                </div>

                <p><?= substr(htmlspecialchars($movie['overview']), 0, 120) ?>...</p>
            </div>
        <?php endforeach; ?>
    </div>
</div>
