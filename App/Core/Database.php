<?php
namespace App\Core;

use mysqli;

class Database
{
    private static ?mysqli $conn = null;

    public static function getConnection(): mysqli
    {
        // Si la connexion existe déjà, on la réutilise
        if (self::$conn instanceof mysqli) {
            return self::$conn;
        }

        // On charge la config
        $config = require __DIR__ . '/../../config/config.php';

        // On crée la connexion MySQL
        self::$conn = new mysqli(
            $config['db_host'],
            $config['db_user'],
            $config['db_pass'],
            $config['db_name'],
            $config['db_port']
        );

        // Gestion d’erreur
        if (self::$conn->connect_error) {
            die('Erreur de connexion MySQL : ' . self::$conn->connect_error);
        }

        return self::$conn;
    }
}
