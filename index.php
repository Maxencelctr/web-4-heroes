<?php
include 'config/config.php';

include 'views/layouts/header.php';

$routes = [
    'base'     => __DIR__ . '/views/pages/home.php',
    'incident' => __DIR__ . '/views/pages/incident.php'
];

$page = $_GET['page'] ?? 'base';

if (isset($routes[$page])) {
    include $routes[$page];
} else {
    echo "Page introuvable";
}

include 'views/layouts/footer.php';
