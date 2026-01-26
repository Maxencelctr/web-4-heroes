<?php
namespace App\Repository;

use App\Core\Database;
use App\Core\User;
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
        $data['role_idrole'] = 3;                  // rôle user
        $data['newsletter_subscribers_id'] = 1;    // newsletter par défaut
        $data['pictureuser'] = null;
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

    /**
     * Récupère un utilisateur par son id et le mappe vers un objet User
     */
    public function findById(int $id): ?User
    {
        $sql = "SELECT * FROM users WHERE id = ? LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            return null;
        }
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        if (!$row) {
            return null;
        }

        $user = new User();
        // Champs minimaux pour l'affichage et la mise à jour
        $user->setId((int)$row['id']);
        $user->setEmail($row['email']);
        // Si des champs sont null/vides en BDD, on fournit des valeurs par défaut sûres
        $user->setLastname(isset($row['lastname']) ? (string)$row['lastname'] : '');
        $user->setPhone(isset($row['phone']) ? (string)$row['phone'] : '');
        $user->setNumrue(isset($row['numrue']) && $row['numrue'] !== '' ? (int)$row['numrue'] : 0);
        $user->setRue(isset($row['rue']) ? (string)$row['rue'] : '');
        $user->setCodepostal(isset($row['codepostal']) && $row['codepostal'] !== '' ? (int)$row['codepostal'] : 0);
        $user->setVille(isset($row['ville']) ? (string)$row['ville'] : '');
        $user->setPays(isset($row['pays']) ? (string)$row['pays'] : '');
        $user->setNewsletterSubscribersId(isset($row['newsletter_subscribers_id']) && $row['newsletter_subscribers_id'] !== ''
            ? (int)$row['newsletter_subscribers_id']
            : null);

        return $user;
    }

    /**
     * Met à jour les informations principales d'un utilisateur.
     * Ne modifie que les champs édités sur la page Mon compte.
     */
    public function update(User $user): bool
    {
        $sql = "UPDATE users
                SET email = ?, phone = ?, numrue = ?, rue = ?, codepostal = ?, ville = ?, pays = ?, newsletter_subscribers_id = ?
                WHERE id = ?";

        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            return false;
        }

        $email = $user->getEmail();
        $phone = $user->getPhone();
        $numrue = $user->getNumrue();
        $rue = $user->getRue();
        $codepostal = $user->getCodepostal();
        $ville = $user->getVille();
        $pays = $user->getPays();
        $newsletterId = $user->getNewsletterSubscribersId(); // peut être null
        $id = $user->getId();

        // Types: s = string, i = int. newsletter peut être null → utiliser bind_param avec types et set null via null variable
        $stmt->bind_param(
            "ssisissii",
            $email,
            $phone,
            $numrue,
            $rue,
            $codepostal,
            $ville,
            $pays,
            $newsletterId,
            $id
        );

        return $stmt->execute();
    }

    public function findAll(): array
    {
        $result = $this->conn->query("SELECT id, firstname, lastname FROM users ORDER BY firstname, lastname");
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    public function saveResetToken(string $email, string $token): bool {
        // Utilise mysqli (aligné avec App\Core\Database)
        $sql = "UPDATE users
                SET reset_token = ?,
                    reset_expires_at = DATE_ADD(NOW(), INTERVAL 1 HOUR)
                WHERE email = ?";

        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param("ss", $token, $email);
        return $stmt->execute();
    }

    public function getUserByToken(string $token) {
        // On vérifie que le token existe ET qu'il n'est pas expiré
        $sql = "SELECT * FROM users
                WHERE reset_token = ?
                  AND reset_expires_at > NOW()
                LIMIT 1";

        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            return null;
        }
        $stmt->bind_param("s", $token);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        return $row ?: null;
    }
    public function updateUserPassword(int $userId, string $hashedPassword): bool {
        // On met à jour le mot de passe ET on vide le token pour qu'il ne soit plus réutilisable
        $sql = "UPDATE users SET
                    pwd = ?,
                    reset_token = NULL,
                    reset_expires_at = NULL
                WHERE id = ?";

        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param("si", $hashedPassword, $userId);
        return $stmt->execute();
    }
    public function getUserById(int $id): ?array
    {
        $sql = "SELECT id, email, firstname, lastname FROM users WHERE id = ? LIMIT 1";

        $stmt = $this->conn->prepare($sql);
        if (!$stmt) return null;

        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        return $user ?: null;
    }

}
