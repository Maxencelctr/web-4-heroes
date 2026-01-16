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
    public function findByEmail(string $email): ?User {
        $query = $this->pdo->prepare("SELECT * FROM users WHERE email = :email");
        $query->execute(['email' => $email]);
        $data = $query->fetch(PDO::FETCH_ASSOC);

        if (!$data) return null;

        $user = new User();
        $user->setId($data['id']);
        $user->setEmail($data['email']);
        $user->setLastname($data['lastname']);
        $user->setFirstname($data['firstname']);
        // TRÈS IMPORTANT : On récupère le mot de passe haché de la BDD
        // Note : Il faut un setter setPwdFromDb ou modifier setPwd pour ne pas re-hacher
        $user->setExistingPwd($data['pwd']);
        $user->setRole($data['role']);

        return $user;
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
