<?php

class UserRepository {
    private PDO $pdo;

    /**
     * Le constructeur récupère la connexion à la base de données
     */
    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Enregistre un objet User en base de données
     */
    public function save(User $user): bool {
        // 1. Préparation de la requête avec les noms de colonnes exacts de ta BDD
        $sql = "INSERT INTO users (
                    email, 
                    pwd, 
                    lastname, 
                    firstname, 
                    gender, 
                    birthdate, 
                    phone, 
                    ville, 
                    rue, 
                    pays, 
                    numrue, 
                    codepostal,
                    role
                ) VALUES (
                    :email, 
                    :pwd, 
                    :lastname, 
                    :firstname, 
                    :gender, 
                    :birthdate, 
                    :phone, 
                    :ville, 
                    :rue, 
                    :pays, 
                    :numrue, 
                    :codepostal,
                    :role
                )";

        $query = $this->pdo->prepare($sql);

        // 2. Liaison des valeurs via les Getters de l'objet User
        return $query->execute([
            'email'      => $user->getEmail(),
            'pwd'        => $user->getPwd(),
            'lastname'   => $user->getLastname(),
            'firstname'  => $user->getFirstname(),
            'gender'     => $user->getGender(),
            'birthdate'  => $user->getBirthdate(),
            'phone'      => $user->getPhone(),
            'ville'      => $user->getVille(),
            'rue'        => $user->getRue(),
            'pays'       => $user->getPays(),
            'numrue'     => $user->getNumrue(),
            'codepostal' => $user->getCodepostal(),
            'role'       => $user->getRole()
        ]);
    }
    public function findByEmail(string $email): ?User {
        $query = $this->pdo->prepare("SELECT * FROM users WHERE email = :email");
        $query->execute(['email' => $email]);
        $data = $query->fetch(PDO::FETCH_ASSOC);

        if (!$data) return null;

        $user = new User();
        $user->setEmail($data['email']);
        // On récupère l'ID pour pouvoir faire l'UPDATE plus tard
        // Il faut que tu aies un setId() dans ton User.php pour cette ligne :
        // $user->setId($data['id']);
        return $user;
    }

    /**
     * Enregistre le jeton et la date d'expiration
     */
    public function setResetToken(string $email, string $token, string $expiry): bool {
        $sql = "UPDATE users SET reset_token = :token, reset_expires_at = :expiry WHERE email = :email";
        $query = $this->pdo->prepare($sql);
        return $query->execute([
            'token'  => $token,
            'expiry' => $expiry, // Ta date + 1h
            'email'  => $email
        ]);
    }
}