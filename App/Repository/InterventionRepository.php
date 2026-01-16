<?php
namespace App\Repository;

use App\Core\Database;
use mysqli;

class InterventionRepository
{
    private mysqli $conn;

    public function __construct()
    {
        $this->conn = Database::getConnection();
    }

    /**
     * Enregistre une intervention
     */
    public function save(array $data): bool
    {
        $sql = "
            INSERT INTO intervention
            (incident_id, hero_profile_id, status, date_open, date_close, review)
            VALUES (?, ?, ?, ?, ?, ?)
        ";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param(
            "iissss",                 // 2 INT + 4 STRING
            $data['incident_id'],     // INT (FK)
            $data['hero_profile_id'], // INT (FK)
            $data['status'],          // STRING
            $data['date_open'],       // STRING (date)
            $data['date_close'],      // STRING (date ou null)
            $data['review']           // STRING (text)
        );

        return $stmt->execute();
    }
}
