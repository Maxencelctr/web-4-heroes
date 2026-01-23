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
    public function getAllVillains(): array
    {
        $sql = "
            SELECT 
                id,
                alias,
                name,
                specialty,
                sector,
                description,
                photo_path
            FROM villain_profile
            ORDER BY name ASC
        ";

        $result = $this->conn->query($sql);
        $villains = [];

        if ($result) {
            while ($row = $result->fetch_assoc()) {
                if (empty($row['photo_path'])) {
                    $row['photo_path'] = 'defaults.jpg';
                }
                $villains[] = $row;
            }
        }

        return $villains;
    }
    public function save(array $data): bool
    {
        $photoPath = !empty($data['photo_path']) ? $data['photo_path'] : 'defaults.jpg';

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
            $photoPath
        );

        return $stmt->execute();
    }
}
