<?php
namespace App\Repository;

use App\Core\Database;
use mysqli;

class TypeRepository
{
    private mysqli $conn;

    public function __construct()
    {
        $this->conn = Database::getConnection();
    }

    /**
     * Insère un type d'incident
     */
    public function save(string $typecol): bool
    {
        $sql = "
            INSERT INTO type (typecol)
            VALUES (?)
        ";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param(
            "s",          // s = string
            $typecol
        );

        return $stmt->execute();
    }

    /**
     * Récupère tous les types (pour le select)
     */
    public function findAll(): array
    {
        $result = $this->conn->query(
            "SELECT idtype, typecol FROM type ORDER BY typecol"
        );

        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
