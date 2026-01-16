<?php
namespace App\Repository;

use App\Core\Database;
use mysqli;

class UserRepository
{
    private mysqli $conn;

    public function __construct()
    {
        $this->conn = Database::getConnection();
    }

    /**
     * Créer un utilisateur
     */
    public function save(array $data): bool
    {
        $sql = "
            INSERT INTO users
            (email, pwd, lastname, firstname, gender, birthdate, phone,
             ville, pictureuser, rue, pays, numrue, codepostal, role_idrole)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param(
            "sssssssssssssi",
            $data['email'],
            $data['pwd'],
            $data['lastname'],
            $data['firstname'],
            $data['gender'],
            $data['birthdate'],
            $data['phone'],
            $data['ville'],
            $data['pictureuser'],
            $data['rue'],
            $data['pays'],
            $data['numrue'],
            $data['codepostal'],
            $data['role_idrole']
        );

        return $stmt->execute();
    }

    /**
     * Trouver un user par email (login)
     */
    public function findByEmail(string $email): ?array
    {
        $stmt = $this->conn->prepare(
            "SELECT * FROM users WHERE email = ?"
        );

        $stmt->bind_param("s", $email);
        $stmt->execute();

        $user = $stmt->get_result()->fetch_assoc();
        return $user ?: null;
    }

    /**
     * Trouver un user par ID
     */
    public function findById(int $id): ?array
    {
        $stmt = $this->conn->prepare(
            "SELECT * FROM users WHERE id = ?"
        );

        $stmt->bind_param("i", $id);
        $stmt->execute();

        $user = $stmt->get_result()->fetch_assoc();
        return $user ?: null;
    }
}
