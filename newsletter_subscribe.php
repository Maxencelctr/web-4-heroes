<?php
// newsletter_subscribe.php (à la racine : web-4-heros/newsletter_subscribe.php)

// Activer l'affichage des erreurs pour le débogage
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Charger la configuration et les classes
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/App/Repository/NewsletterRepository.php';
require_once __DIR__ . '/App/Controllers/NewsletterController.php';

// Instanciation du Repository et du Controller
$newsletterRepo = new NewsletterRepository($conn);
$controller = new NewsletterController($newsletterRepo);

// Appeler la méthode subscribe
$controller->subscribe();