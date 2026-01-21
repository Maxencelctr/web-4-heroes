<?php
include 'config/config.php';
?>

<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Heroes SOS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <!-- Utilisation de chemins absolus avec le préfixe du projet pour éviter les 404 -->
    <link rel="stylesheet" href="/web-4-heros/public/CSS/style.css">
    <link rel="stylesheet" href="../public/CSS/style.css">
</head>
<body>

<header>
    <nav class="navbar navbar-expand-lg navbar-light bg-light py-3">
        <div class="container">

            <!-- Bouton burger (mobile) -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Menu gauche + logo + menu droite -->
            <div class="collapse navbar-collapse" id="mainNavbar">

                <!-- Menu gauche -->
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 text-center text-lg-start">
                    <li class="nav-item">
                        <a class="nav-link" href="/web-4-heros/heroesdashboard">Accueil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/web-4-heros/Daschboard">Recherche</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/web-4-heros/incident">Déclarer Incident</a>
                    </li>
                </ul>

                <!-- Logo centré sur PC -->
                <a class="navbar-brand mx-auto d-none d-lg-block" href="/web-4-heros/">
                    <img src="/web-4-heros/public/img/logo.png" alt="Heroes SOS" height="60">
                </a>

                <!-- Menu droite -->
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 text-center text-lg-end">
                    <li class="nav-item">
                        <a class="nav-link" href="/web-4-heros/encyclopedie">Comment ça marche ?</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/web-4-heros/myaccount">Mon espace</a>
                    </li>
                </ul>

            </div>

            <!-- Logo visible uniquement sur mobile -->
            <a class="navbar-brand d-lg-none mx-auto" href="/web-4-heros/">
                <img src="/web-4-heros/public/img/logo.png" alt="Heroes SOS" height="50">
            </a>

        </div>
    </nav>
</header>

