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
        (incidents_id, hero_profile_id, status, date_open, date_close, review_idreview)
        VALUES (?, ?, ?, ?, ?, ?)
    ";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            return false;
        }

        // Utiliser review_idreview = 1 si aucune review n'est fournie
        $reviewId = $data['review_idreview'] ?? 1;

        $stmt->bind_param(
            "iisssi",
            $data['incident_id'],      // correspond à incidents_id
            $data['hero_profile_id'],  // id du héros
            $data['status'],           // progress
            $data['date_open'],        // date de début
            $data['date_close'],       // null pour l'instant
            $reviewId                  // review_idreview = 1
        );

        return $stmt->execute();
    }


}
