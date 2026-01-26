<?php
namespace App\Repository;

use App\Core\Database;
use mysqli;
use mysqli_sql_exception;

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
        $allowedStatus = ['open', 'progress', 'close'];
        $status = strtolower($data['status'] ?? 'open');

        if (!in_array($status, $allowedStatus, true)) {
            $status = 'open';
        }

        $dateClose = $data['date_close'] ?? null;
        $reviewId  = $data['review_idreview'] ?? 1;

        $sql = "
        INSERT INTO intervention
        (incidents_id, hero_profile_id, status, date_open, date_close, review_idreview)
        VALUES (?, ?, ?, ?, ?, ?)
    ";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param(
            "iisssi",
            $data['incident_id'],
            $data['hero_profile_id'],
            $status,
            $data['date_open'],
            $dateClose,
            $reviewId
        );

        return $stmt->execute();
    }



    /**
     * Récupère les interventions d’un héros
     */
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
        if (!$stmt) {
            error_log("Erreur préparation SQL : " . $this->conn->error);
            return [];
        }

        $stmt->bind_param("i", $heroId);
        $stmt->execute();

        $result = $stmt->get_result();
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }
    public function existsForIncident(int $incidentId): bool
    {
        $sql = "SELECT 1 FROM intervention WHERE incidents_id = ? LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $incidentId);
        $stmt->execute();
        $stmt->store_result();

        return $stmt->num_rows > 0;
    }

    public function findById(int $id): ?array
    {
        $sql = "SELECT * FROM intervention WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) return null;

        $stmt->bind_param("i", $id);
        $stmt->execute();

        $result = $stmt->get_result();
        return $result->fetch_assoc() ?: null;
    }


    public function update(int $id, array $data): bool
    {
        $sql = "UPDATE intervention
            SET status = ?, date_close = ?, review_idreview = ?
            WHERE id = ?";

        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            error_log("Erreur préparation SQL update intervention : " . $this->conn->error);
            return false;
        }

        $stmt->bind_param(
            "ssii",
            $data['status'],
            $data['date_close'],
            $data['review_idreview'],
            $id
        );

        $success = $stmt->execute();
        if (!$success) {
            error_log("Erreur execution update intervention : " . $stmt->error);
        }

        return $success;
    }



}
