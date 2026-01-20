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
        //table = incidents (d'après ton script MySQL)
        $sql = "
            INSERT INTO incidents
            (description, date, priority, status, pays, city, rue, numrue, type_idtype, users_id, villain_profile_id)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ";

        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            return false;
        }

        // villain_profile_id optionnel => NULL si vide
        $villainId = $data['villain_profile_id'] ?? null;
        if ($villainId === '' || $villainId === 0) {
            $villainId = null;
        }

        //Types :
        // description/date/priority/status/pays/city/rue = 7 strings
        // numrue = int
        // type_idtype = int
        // users_id = int
        // villain_profile_id = int (nullable)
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
            $data['users_id'],// clée étrangére
            $villainId
        );

        return $stmt->execute();
    }
}
