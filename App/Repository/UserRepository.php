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

    public function save(array $data): bool
    {
        $sql = "
            INSERT INTO users
            (email, pwd, lastname, firstname, gender, birthdate, phone, ville, pictureuser,
             newsletter_subscribers_id, rue, pays, numrue, codepostal, role_idrole)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ";

        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            return false;
        }

        // newsletter peut être NULL
        $newsletterId = $data['newsletter_subscribers_id'] ?? null;
        if ($newsletterId === '' || $newsletterId === 0) {
            $newsletterId = null;
        }

        $pictureuser = $data['pictureuser'] ?? null;

        $stmt->bind_param(
            "sssssssssisssii",
            $data['email'],
            $data['pwd'],
            $data['lastname'],
            $data['firstname'],
            $data['gender'],
            $data['birthdate'],
            $data['phone'],
            $data['ville'],
            $pictureuser,
            $newsletterId,
            $data['rue'],
            $data['pays'],
            $data['numrue'],
            $data['codepostal'],
            $data['role_idrole']
        );

        return $stmt->execute();
    }

    public function findByEmail(string $email): ?array
    {
        $sql = "SELECT * FROM users WHERE email = ? LIMIT 1";

        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            return null;
        }

        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        return $user ?: null;
    }

}
