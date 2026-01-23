<?php
namespace App\Repository;

use App\Core\Database;
use mysqli;

class HeroProfileRepository
{
    private mysqli $conn;

    public function __construct()
    {
        $this->conn = Database::getConnection();
    }

    /**
     * Récupère tous les super héros actifs
     *
     * @return array
     */
    public function getAllHeroes(): array
    {
        $sql = "
            SELECT
                id,
                alias,
                description,
                pictureheros,
                is_active,
                specialty,
                sector,
                users_id
            FROM hero_profile
            WHERE is_active = 1
            ORDER BY alias ASC
        ";

        $result = $this->conn->query($sql);
        $heroes = [];

        if ($result) {
            while ($row = $result->fetch_assoc()) {
                // Si photo profil  est vide, mettre la photo par défaut
                if (empty($row['pictureheros'])) {
                    $row['pictureheros'] = 'defaults.jpg';
                }
                $heroes[] = $row;
            }
        }

        return $heroes;
    }

    /**
     * Enregistre un nouveau super héros
     *
     * @param array $data
     * @return bool
     */
    public function save(array $data): bool
    {

        $photoPath = !empty($data['pictureheros']) ? $data['pictureheros'] : 'defaults.jpg';

        $sql = "
            INSERT INTO hero_profile
            (alias, description, pictureheros, is_active, users_id, specialty, sector)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ";

        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            return false;
        }

        $stmt->bind_param(
            "sssiiss",
            $data['alias'],
            $data['description'],
            $photoPath,
            $data['is_active'],
            $data['users_id'],
            $data['specialty'],
            $data['sector']
        );

        return $stmt->execute();
    }
    public function findByUserId(int $userId): ?array
    {
        $sql = "SELECT * FROM hero_profile WHERE users_id = ? LIMIT 1";
        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            return null;
        }

        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();

        return $result ? $result->fetch_assoc() : null;
    }

}
