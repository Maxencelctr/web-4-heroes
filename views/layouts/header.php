<?php
include 'config/config.php';
?>

<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Heroes SOS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

</head>
<body>

<header class="d-flex justify-content-around align-items-center">
    <nav class="d-flex flex-row">
        <div class="p-4">
            <a href="/" class="d-block">Accueil</a>
        </div>
        <div class="p-4">
            <a href="/web-4-heros/Daschboard" class="d-block">Recherche</a>
        </div>
        <div class="p-4">
            <a href="/web-4-heros/incident" class="d-block">Déclarer Incident</a>
        </div>
    </nav>

    <div>
        <img src="public/img/logo.png" alt="logos Heroes SOS">
    </div>

    <nav class="d-flex flex-row">
        <div class="p-4"><a  href="/web-4-heros/encyclopedie" class="d-block">Comment sa marche ?</a></div>
        <div class="p-4"><a href="/web-4-heros/myaccount" class="d-block">Mon espace</a></div>
    </nav>
</header>
