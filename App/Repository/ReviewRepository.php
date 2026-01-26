<?php
namespace App\Repository;

use App\Core\Database;
use mysqli;

class ReviewRepository
{
    private mysqli $conn;

    public function __construct()
    {
        // Connexion à la base de données via Database
        $this->conn = Database::getConnection();
    }

    /**
     * Crée un review et retourne l'ID
     */
    public function create(string $reviewNote): int
    {
        // On n'insère que la colonne reviewnote
        $sql = "INSERT INTO review (reviewnote) VALUES (?)";

        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            throw new \Exception("Erreur préparation SQL : " . $this->conn->error);
        }

        // Lier le paramètre
        $stmt->bind_param("s", $reviewNote);

        // Exécuter et retourner l'ID inséré
        $stmt->execute();

        return $stmt->insert_id;
    }
    
    /**
     * Récupère un review par son ID
     */
    public function findById(int $id): ?array
    {
        // Changer 'id' par 'idreview'
        $sql = "SELECT * FROM review WHERE idreview = ?";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) return null;

        $stmt->bind_param("i", $id);
        $stmt->execute();

        $result = $stmt->get_result();
        return $result->fetch_assoc() ?: null;
    }

}
