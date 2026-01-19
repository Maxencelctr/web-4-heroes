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
     * Récupère tous les vilains (pour remplir un select)
     */
    public function findAll(): array
    {
        $sql = "SELECT id, alias FROM villain_profile ORDER BY alias";
        $result = $this->conn->query($sql);

        if (!$result) {
            return [];
        }

        return $result->fetch_all(MYSQLI_ASSOC);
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
