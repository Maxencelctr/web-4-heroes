<?php
namespace App\Repository;

use App\Core\User;
use PDO;

class UserRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Créer un utilisateur
     */
    public function save(User $user): bool {
        $sql = "INSERT INTO users (
                email, pwd, lastname, firstname, gender, 
                birthdate, phone, ville, pictureuser, 
                newsletter_subscribers_id, rue, pays, 
                numrue, codepostal, role_idrole
            ) VALUES (
                :email, :pwd, :lastname, :firstname, :gender, 
                :birthdate, :phone, :ville, :pictureuser, 
                :newsletter_id, :rue, :pays, 
                :numrue, :codepostal, :role
            )";

        $query = $this->pdo->prepare($sql);

        return $query->execute([
            'email'         => $user->getEmail(),
            'pwd'           => $user->getPwd(),
            'lastname'      => $user->getLastname(),
            'firstname'     => $user->getFirstname(),
            'gender'        => $user->getGender(),
            'birthdate'     => $user->getBirthdate(),
            'phone'         => $user->getPhone(),
            'ville'         => $user->getVille(),
            'pictureuser'   => $user->getPictureuser(),
            'newsletter_id' => $user->getNewsletterSubscribersId(),
            'rue'           => $user->getRue(),
            'pays'          => $user->getPays(),
            'numrue'        => $user->getNumrue(),
            'codepostal'    => $user->getCodepostal(),
            'role'          => $user->getRoleIdrole()
        ]);
    }

    /**
     * Trouver un user par email (login)
     */
    public function findByEmail(string $email): ?User {
        // 1. On prépare la requête SQL
        $query = $this->pdo->prepare("SELECT * FROM users WHERE email = :email");
        $query->execute(['email' => $email]);
        $data = $query->fetch(\PDO::FETCH_ASSOC);

        // 2. Si aucun utilisateur n'est trouvé, on retourne null
        if (!$data) return null;

        // 3. On "hydrate" l'objet User avec les données de l'image 4
        $user = new \User();
        $user->setId((int)$data['id']);
        $user->setEmail($data['email']);
        $user->setHashFromDb($data['pwd']); // On récupère le hash stocké
        $user->setFirstname($data['firstname']);
        $user->setLastname($data['lastname']);
        $user->setRoleIdrole((int)$data['role_idrole']); // Nom exact de l'image 4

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
