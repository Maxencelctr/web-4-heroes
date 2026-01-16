<?php
namespace App\Repository;

use App\Core\Database;
use mysqli;

class IncidentRepository
{
    private mysqli $conn;

    public function __construct()
    {
        $this->conn = Database::getConnection();
    }

    public function save(array $data): bool
    {
        $sql = "
            INSERT INTO incident
            (description, date, priority, status, pays, city, rue, numrue, type_idtype, users_id, villain_profile_id)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ";

        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            return false;
        }

        $stmt->bind_param(
            "sssssssiiii",
            $data['description'],
            $data['date'],
            $data['priority'],
            $data['status'],
            $data['pays'],
            $data['city'],
            $data['rue'],
            $data['numrue'],
            $data['type_idtype'],
            $data['users_id'],
            $data['villain_profile_id']
        );

        return $stmt->execute();
    }
}
