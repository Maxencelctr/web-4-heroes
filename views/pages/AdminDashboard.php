<?php
?>

<section class="container py-5">

    <!-- Titre et bouton déconnexion -->
    <div class="d-flex justify-content-between align-items-center mb-5 p-3">
        <h1 class="mb-0">Dashboard</h1>
        <form action="/web-4-heros/logout" method="POST">
            <button type="submit" class="btn btn-danger">Déconnexion</button>
        </form>
    </div>

    <!-- Ligne 1 -->
    <div class="row text-center mb-4 p-3">
        <div class="col-md-3 col-6 mb-3">
            <a href="/web-4-heros/gestionincident" class="btn btn-outline-primary w-100">Gestion incident</a>
        </div>
        <div class="col-md-3 col-6 mb-3">
            <a href="#" class="btn btn-outline-primary w-100">Type gestion</a>
        </div>
        <div class="col-md-3 col-6 mb-3">
            <a href="#" class="btn btn-outline-primary w-100">Gestion intervention</a>
        </div>
        <div class="col-md-3 col-6 mb-3">
            <a href="#" class="btn btn-outline-primary w-100">Archive incident</a>
        </div>
    </div>

    <!-- Ligne 2 -->
    <div class="row text-center mb-4 p-3">
        <div class="col-md-4 col-6 mb-3">
            <a href="#" class="btn btn-outline-success w-100">Gestion utilisateur</a>
        </div>
        <div class="col-md-4 col-6 mb-3">
            <a href="#" class="btn btn-outline-success w-100">Gestion héros</a>
        </div>
        <div class="col-md-4 col-6 mb-3">
            <a href="#" class="btn btn-outline-success w-100">Gestion rôle</a>
        </div>
    </div>

    <!-- Ligne 3 -->
    <div class="row text-center mb-4 p-3">
        <div class="col-md-4 col-6 mb-3">
            <a href="#" class="btn btn-outline-danger w-100">Gestion vilain</a>
        </div>
        <div class="col-md-4 col-6 mb-3">
            <a href="#" class="btn btn-outline-danger w-100">Création vilain</a>
        </div>
        <div class="col-md-4 col-6 mb-3">
            <a href="#" class="btn btn-outline-danger w-100">Historique vilain</a>
        </div>
    </div>

    <!-- Ligne 4 -->
    <div class="row text-center mb-4 p-3">
        <div class="col-md-4 col-6 mb-3">
            <a href="#" class="btn btn-outline-warning w-100">Newsletter gestion</a>
        </div>
        <div class="col-md-4 col-6 mb-3 ">
            <a href="#" class="btn btn-outline-warning w-100">Équipe gestion</a>
        </div>
        <div class="col-md-4 col-6 mb-3 ">
            <a href="#" class="btn btn-outline-warning w-100">Gestion email</a>
        </div>
    </div>

    <!-- Ligne 5 -->
    <div class="row text-center p-3">
        <div class="col-md-4 col-12 mb-3 mx-auto">
            <a href="#" class="btn btn-outline-info w-100">Movie gestion</a>
        </div>
    </div>

</section>
