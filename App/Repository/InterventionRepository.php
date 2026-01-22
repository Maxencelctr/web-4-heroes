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
    public function getInterventionsByHero(int $heroId): array
    {
        $sql = "
        SELECT
            i.id AS incident_id,
            i.description AS incident_description,
            i.date AS incident_date,
            i.priority AS incident_priority,
            i.status AS incident_status,
            i.pays AS incident_pays,
            i.city AS incident_city,
            i.rue AS incident_rue,
            i.numrue AS incident_numrue,
            CONCAT(u.firstname, ' ', u.lastname) AS user_name,
            v.alias AS villain_name,
            iv.id AS intervention_id,
            iv.status AS intervention_status,
            iv.date_open,
            iv.date_close,
            iv.review_idreview
        FROM intervention iv
        INNER JOIN incidents i ON iv.incidents_id = i.id
        INNER JOIN users u ON i.users_id = u.id
        LEFT JOIN villain_profile v ON i.villain_profile_id = v.id
        WHERE iv.hero_profile_id = ?
        ORDER BY iv.date_open DESC
    ";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $heroId);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }



}
