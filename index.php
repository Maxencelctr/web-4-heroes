<?php
include 'config/config.php';

include 'views/layouts/header.php';

$routes = [
    'base'=> __DIR__ .'/views/pages/home.php'
];

$page = $_GET['page'] ?? 'base';

include 'views/layouts/footer.php';
