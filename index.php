<?php
include 'config/config.php';

include 'views/layouts/header.php';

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
