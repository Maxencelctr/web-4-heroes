<?php
namespace App\Repository;

use App\Core\Database;
use mysqli;

class ReviewRepository
{
    private mysqli $conn;

    public function __construct()
    {
        $this->conn = Database::getConnection();
    }

    /**
     * Enregistre une note de review
     */
    public function save(int $reviewNote): bool
    {
        $sql = "
            INSERT INTO review (reviewnote)
            VALUES (?)
        ";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param(
            "i",          // i = integer
            $reviewNote
        );

        return $stmt->execute();
    }
}
