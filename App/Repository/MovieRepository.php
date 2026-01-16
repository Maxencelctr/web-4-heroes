<?php
namespace App\Repository;

use App\Core\Database;
use mysqli;

class MovieRepository
{
    private mysqli $conn;

    public function __construct()
    {
        $this->conn = Database::getConnection();
    }

    /**
     * Enregistre un film
     */
    public function save(array $data): bool
    {
        $sql = "
            INSERT INTO movie
            (title, description, imbd_path, poster_path)
            VALUES (?, ?, ?, ?)
        ";

        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            return false;
        }

        $stmt->bind_param(
            "ssss",                 // 4 strings = 4 colonnes
            $data['title'],
            $data['description'],
            $data['imbd_path'],
            $data['poster_path']
        );

        return $stmt->execute();
    }
}
