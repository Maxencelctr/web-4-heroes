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

    /**
     * Récupérer tous les incidents
     */
    public function getAllIncidents(): array
    {
        $sql = "
            SELECT
                i.id,
                i.description,
                i.date,
                i.priority,
                i.status,
                i.success,
                i.pays,
                i.city,
                i.rue,
                i.numrue,
                i.type_idtype,
                i.users_id,
                i.villain_profile_id,
                t.typecol AS type_name,
                CONCAT(u.firstname, ' ', u.lastname) AS user_name,
                v.alias AS villain_name
            FROM incidents i
            LEFT JOIN type t ON i.type_idtype = t.idtype
            LEFT JOIN users u ON i.users_id = u.id
            LEFT JOIN villain_profile v ON i.villain_profile_id = v.id
            ORDER BY i.date DESC
        ";

        $result = $this->conn->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    /**
     * Trouver un incident par ID
     */
    public function find(int $id): ?array
    {
        $sql = "
            SELECT
                i.id,
                i.description,
                i.date,
                i.priority,
                i.status,
                i.success,
                i.pays,
                i.city,
                i.rue,
                i.numrue,
                i.type_idtype,
                i.users_id,
                i.villain_profile_id,
                t.typecol AS type_name,
                CONCAT(u.firstname, ' ', u.lastname) AS user_name,
                v.alias AS villain_name
            FROM incidents i
            LEFT JOIN type t ON i.type_idtype = t.idtype
            LEFT JOIN users u ON i.users_id = u.id
            LEFT JOIN villain_profile v ON i.villain_profile_id = v.id
            WHERE i.id = ?
        ";

        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            return null;
        }

        $stmt->bind_param("i", $id);
        $stmt->execute();

        $result = $stmt->get_result();
        return $result ? $result->fetch_assoc() : null;
    }

    /**
     * Ajouter un incident
     */
    public function save(array $data): bool
    {
        $status = $this->normalizeStatus($data['status'] ?? 'open');

        $stmt = $this->conn->prepare("
        INSERT INTO incidents
        (description, date, priority, status, pays, city, rue, numrue, type_idtype, users_id, villain_profile_id)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

        if (!$stmt) {
            error_log("Erreur préparation SQL : " . $this->conn->error);
            return false;
        }

        $villainId = $data['villain_profile_id'] ?? null;

        $stmt->bind_param(
            "sssssssiiii",
            $data['description'],
            $data['date'],
            $data['priority'],
            $status,
            $data['pays'],
            $data['city'],
            $data['rue'],
            $data['numrue'],
            $data['type_idtype'],
            $data['users_id'],
            $villainId
        );

        return $stmt->execute();
    }

    /**
     * Mettre à jour un incident
     */
    public function update(int $id, array $data): bool
    {
        $sql = "
            UPDATE incidents SET
                description = ?,
                date = ?,
                priority = ?,
                status = ?,
                success = ?,
                pays = ?,
                city = ?,
                rue = ?,
                numrue = ?,
                type_idtype = ?,
                users_id = ?,
                villain_profile_id = ?
            WHERE id = ?
        ";

        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            return false;
        }

        $villainId = $data['villain_profile_id'] ?? null;
        if ($villainId === '' || $villainId === 0) {
            $villainId = null;
        }

        $stmt->bind_param(
            "ssssssssiiiii",
            $data['description'],     // s
            $data['date'],            // s
            $data['priority'],        // s
            $data['status'],          // s
            $data['success'],         // s
            $data['pays'],            // s
            $data['city'],            // s
            $data['rue'],             // s
            $data['numrue'],          // i
            $data['type_idtype'],     // i
            $data['users_id'],        // i
            $villainId,               // i
            $id                        // i
        );

        return $stmt->execute();
    }

    /**
     * Supprimer un incident
     */
    public function delete(int $id): bool
    {
        $stmt = $this->conn->prepare("DELETE FROM incidents WHERE id = ?");
        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    /**
     * Récupérer les incidents par statut
     */
    public function getIncidentsByStatus(string $status): array
    {
        $sql = "
            SELECT
                i.id,
                i.description,
                i.date,
                i.priority,
                i.status,
                i.success,
                i.pays,
                i.city,
                i.rue,
                i.numrue,
                i.type_idtype,
                i.users_id,
                i.villain_profile_id,
                t.typecol AS type_name,
                CONCAT(u.firstname, ' ', u.lastname) AS user_name,
                v.alias AS villain_name
            FROM incidents i
            LEFT JOIN type t ON i.type_idtype = t.idtype
            LEFT JOIN users u ON i.users_id = u.id
            LEFT JOIN villain_profile v ON i.villain_profile_id = v.id
            WHERE i.status = ?
            ORDER BY i.date DESC
        ";

        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            return [];
        }

        $stmt->bind_param("s", $status);
        $stmt->execute();

        $result = $stmt->get_result();
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    // doublon
    public function isDuplicateIncident(array $data): bool
    {
        $incidents = $this->getAllIncidents();

        foreach ($incidents as $incident) {
            $incidentLieu = $incident['pays'] . '|' . $incident['city'] . '|' . $incident['rue'] . '|' . $incident['numrue'];
            $newLieu = $data['pays'] . '|' . $data['city'] . '|' . $data['rue'] . '|' . $data['numrue'];

            if ($incidentLieu === $newLieu) {
                return true; // doublon trouvé
            }
        }

        return false; // aucun doublon
    }

    public function updateStatus(int $incidentId, string $status): bool
    {
        $sql = "UPDATE incidents SET status = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param("si", $status, $incidentId);
        return $stmt->execute();
    }

    public function getInterventionsByHero(int $heroId): array
    {
        $sql = "
        SELECT
            iv.id AS intervention_id,
            iv.status AS intervention_status,
            iv.date_open,
            iv.date_close,
            i.description AS incident_description,
            i.date AS incident_date,
            i.priority,
            i.status AS incident_status,
            i.pays,
            i.city,
            i.rue,
            i.numrue,
            t.typecol AS type_name,
            CONCAT(u.firstname, ' ', u.lastname) AS user_name,
            v.alias AS villain_name
        FROM interventions iv
        JOIN incidents i ON iv.incident_id = i.id
        LEFT JOIN type t ON i.type_idtype = t.idtype
        LEFT JOIN users u ON iv.user_id = u.id
        LEFT JOIN villain_profile v ON iv.villain_id = v.id
        WHERE iv.hero_id = ?
        ORDER BY iv.date_open DESC
    ";

        $stmt = $this->conn->prepare($sql);
        if (!$stmt) return [];

        $stmt->bind_param("i", $heroId);
        $stmt->execute();
        $result = $stmt->get_result();

        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    private function normalizeStatus(string $status): string
    {
        $status = strtolower(trim($status)); // minuscule + trim espaces
        $allowed = ['open', 'progress', 'close'];

        if (!in_array($status, $allowed, true)) {
            $status = 'open'; // valeur par défaut
        }

        return $status;
    }

    /**
     * Récupère les incidents d'un utilisateur spécifique
     */
    public function getIncidentsByUserId(int $userId): array
    {
        $sql = "
        SELECT
            i.id,
            i.description,
            i.date,
            i.priority,
            i.status,
            i.city,
            i.pays,
            i.rue,
            i.numrue,
            t.typecol AS type_name,
            v.alias AS villain_name
        FROM incidents i
        LEFT JOIN `type` t ON i.type_idtype = t.idtype
        LEFT JOIN `villain_profile` v ON i.villain_profile_id = v.id
        WHERE i.users_id = ?
        ORDER BY i.date DESC
    ";

        $stmt = $this->conn->prepare($sql);
        if (!$stmt) return [];

        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $result = $stmt->get_result();

        return $result->fetch_all(MYSQLI_ASSOC) ?: [];
    }

}
