<?php
namespace App\Repository;

use App\Core\Database;
use mysqli;

class RoleRepository
{
    private mysqli $conn;

    public function __construct()
    {
        $this->conn = Database::getConnection();
    }

    /**
     * Récupérer tous les rôles
     */
    public function findAll(): array
    {
        $result = $this->conn->query(
            "SELECT idrole, rolename FROM role ORDER BY rolename"
        );

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Récupérer un rôle par ID
     */
    public function findById(int $id): ?array
    {
        $stmt = $this->conn->prepare(
            "SELECT idrole, rolename FROM role WHERE idrole = ?"
        );

        $stmt->bind_param("i", $id);
        $stmt->execute();

        $result = $stmt->get_result()->fetch_assoc();
        return $result ?: null;
    }
}
