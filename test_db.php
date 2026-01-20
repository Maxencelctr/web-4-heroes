<?php

require __DIR__ . '/App/Core/Database.php';

use App\Core\Database;

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = Database::getConnection();
    echo "Connexion OK";
} catch (\Exception $e) {
    echo "Erreur : " . $e->getMessage();
}
