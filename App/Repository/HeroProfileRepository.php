<?php
namespace App\Repository;

use App\Core\Database;
use mysqli;

class HeroProfileRepository
{
    private mysqli $conn;

    public function __construct()
    {
        $this->conn = Database::getConnection();
    }

    public function save(array $data): bool
    {
        $sql = "
            INSERT INTO hero_profile
            (alias, description, pictureheros, is_active, user_id, specialty, sector)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ";

        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            return false;
        }

        $stmt->bind_param(
            "sssiiss",
            $data['alias'],          // string
            $data['description'],    // string
            $data['pictureheros'],   // string (URL / path)
            $data['is_active'],      // int (0 ou 1)
            $data['user_id'],        // int
            $data['specialty'],      // string
            $data['sector']          // string
        );

        return $stmt->execute();
    }
}
