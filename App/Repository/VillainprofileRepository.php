<?php
namespace App\Repository;

use App\Core\Database;
use mysqli;

class VillainProfileRepository
{
    private mysqli $conn;

    public function __construct()
    {
        $this->conn = Database::getConnection();
    }

    /**
     * Sauvegarde un profil de vilain
     */
    public function save(array $data): bool
    {
        $sql = "
            INSERT INTO villain_profile
            (alias, name, specialty, sector, description, photo_path)
            VALUES (?, ?, ?, ?, ?, ?)
        ";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param(
            "ssssss",
            $data['alias'],
            $data['name'],
            $data['specialty'],
            $data['sector'],
            $data['description'],
            $data['photo_path']
        );

        return $stmt->execute();
    }
}
