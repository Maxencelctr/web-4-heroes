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

    // Récupérer tous les incidents
    public function getAllIncident(): array
    {
        $sql = "
            SELECT
                i.id,
                i.description,
                i.date,
                i.priority,
                i.status,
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
        ";

        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Trouver un incident par ID
    public function find(int $id): ?array
    {
        $stmt = $this->conn->prepare("
            SELECT
                i.id,
                i.description,
                i.date,
                i.priority,
                i.status,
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
        ");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc() ?: null;
    }

    // Ajouter un incident
    public function save(array $data): bool
    {
        $sql = "
            INSERT INTO incidents
            (description, date, priority, status, pays, city, rue, numrue, type_idtype, users_id, villain_profile_id)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) return false;

        $villainId = $data['villain_profile_id'] ?? null;
        if ($villainId === '' || $villainId === 0) $villainId = null;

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
            $villainId
        );

        return $stmt->execute();
    }

    // Mettre à jour un incident
    public function update(int $id, array $data): bool
    {
        $sql = "
            UPDATE incidents SET
                description = ?,
                date = ?,
                priority = ?,
                status = ?,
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
        if (!$stmt) return false;

        $villainId = $data['villain_profile_id'] ?? null;
        if ($villainId === '' || $villainId === 0) $villainId = null;

        $stmt->bind_param(
            "sssssssiiiii",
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
            $villainId,
            $id
        );

        return $stmt->execute();
    }

    // Supprimer un incident
    public function delete(int $id): bool
    {
        $stmt = $this->conn->prepare("DELETE FROM incidents WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function getIncidentsByStatus(string $status): array
    {
        $sql = "
        SELECT
            i.id,
            i.description,
            i.date,
            i.priority,
            i.status,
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
        if (!$stmt) return []; // sécurité si préparation échoue

        $stmt->bind_param("s", $status);
        $stmt->execute();

        $result = $stmt->get_result();
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }
}
