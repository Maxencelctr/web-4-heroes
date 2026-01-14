<?php
// index.php

// ✅ Chargement de la configuration
require_once __DIR__ . '/config/config.php';

// ✅ Chargement du Repository et du Controller
require_once __DIR__ . '/App/Repository/NewsletterRepository.php';
require_once __DIR__ . '/App/Controllers/NewsletterController.php';

// ✅ Instanciation du Repository et du Controller
$newsletterRepo = new NewsletterRepository($conn);
$controller = new NewsletterController($newsletterRepo);

// ✅ Récupération de l'URI et nettoyage
$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// LOG pour déboguer
file_put_contents(__DIR__ . '/debug.log', 
    date('Y-m-d H:i:s') . " - URI demandée: $requestUri\n", 
    FILE_APPEND
);

// ✅ Routing pour la newsletter
if ($requestUri === '/Projets/web-4-heros/newsletter/subscribe') {
    file_put_contents(__DIR__ . '/debug.log', "Route newsletter détectée!\n", FILE_APPEND);
    $controller->subscribe();
    exit;
}

// ✅ Chargement des vues pour les autres pages
require_once __DIR__ . '/views/layouts/header.php';

// ✅ Définition des routes pour les pages
$routes = [
    'base'     => __DIR__ . '/views/pages/home.php',
    'incident' => __DIR__ . '/views/pages/incident.php',
    'confirmation-inscription' => __DIR__ .'/views/pages/account_created.php',
    'alerte-heros' => __DIR__ .'/views/pages/application_for_superhero_status.php',
    'mdpr' => __DIR__ . '/views/pages/password_reset.php',
    'ssce' => __DIR__ .'/views/pages/application_for_superhero_status.php'
];

$page = $_GET['page'] ?? 'base';

if (isset($routes[$page])) {
    include $routes[$page];
} else {
    echo "Page introuvable";
}

include 'views/layouts/footer.php';