<?php

spl_autoload_register(function (string $class) {

    // Ne charger que les classes App\
    if (strpos($class, 'App\\') !== 0) {
        return;
    }

    // On remonte de /vendor vers la racine du projet
    $baseDir = dirname(__DIR__) . '/';

    // App\Core\Router → App/Core/Router.php
    $file = $baseDir . str_replace('\\', '/', $class) . '.php';

    if (file_exists($file)) {
        require_once $file;
    }
});
