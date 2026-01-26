<?php

namespace App\Core;
use Exception;
use DateTime;

class User {
    // ==========================================
    // 1. PROPRIÉTÉS (Synchronisées avec la BDD)
    // ==========================================
    private ?int $id = null;
    private string $email;
    private string $pwd;
    private string $lastname;
    private string $firstname;
    private string $gender; // Male, Femelle, other
    private string $birthdate;
    private string $phone;
    private string $ville;
    private string $rue;
    private string $pays;
    private int $numrue;
    private int $codepostal;
    private ?string $pictureuser = null;
    private int $role_idrole = 2;
    private ?int $newsletter_subscribers_id = 1;
    private ?string $reset_token = null;
    private ?string $reset_expires_at = null;

    // ==========================================
    // 2. SETTERS (Validation et Sécurité)
    // ==========================================

    public function setId(int $id): void {
        $this->id = $id;
    }

    public function setEmail(string $email): void {
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->email = $email;
        } else {
            throw new Exception("Format d'email invalide.");
        }
    }

    public function setPwd(string $password): void {
        // On hache le mot de passe pour la sécurité avant de le stocker dans $pwd
        $this->pwd = password_hash($password, PASSWORD_DEFAULT);
    }

    public function setLastname(string $lastname): void {
        $this->lastname = trim(strip_tags($lastname));
    }

    public function setFirstname(string $firstname): void {
        $this->firstname = trim(strip_tags($firstname));
    }

    public function setGender(string $gender): void {
        // Doit correspondre à l'ENUM de ta BDD
        $allowed = ['Male', 'Femelle', 'other'];
        if (in_array($gender, $allowed)) {
            $this->gender = $gender;
        } else {
            throw new Exception("Le genre doit être 'Male', 'Femelle' ou 'other'.");
        }
    }

    public function setBirthdate(string $birthdate): void {
        $date = DateTime::createFromFormat('Y-m-d', $birthdate);
        if ($date && $date->format('Y-m-d') === $birthdate) {
            $this->birthdate = $birthdate;
        } else {
            throw new Exception("Format de date invalide (AAAA-MM-JJ attendu).");
        }
    }

    public function setPhone(string $phone): void {
        // On nettoie mais on garde en string car un numéro peut commencer par 0
        $this->phone = trim($phone);
    }

    public function setVille(string $ville): void {
        $this->ville = trim(strip_tags($ville));
    }

    public function setRue(string $rue): void {
        $this->rue = trim(strip_tags($rue));
    }

    public function setPays(string $pays): void {
        $this->pays = trim(strip_tags($pays));
    }

    public function setNumrue(int $numrue): void {
        $this->numrue = $numrue;
    }

    public function setCodepostal(int $codepostal): void {
        $this->codepostal = $codepostal;
    }
    public function setRoleIdrole(int $role): void { $this->role_idrole = $role; }

    public function setResetToken(?string $token): void { $this->reset_token = $token; }
    public function setResetExpiresAt(?string $date): void { $this->reset_expires_at = $date; }
    public function setPictureuser(?string $path): void { $this->pictureuser = $path; }
    public function setNewsletterSubscribersId(?int $id): void { $this->newsletter_subscribers_id = $id; }
    public function setHashFromDb(string $hash): void {
        $this->pwd = $hash;
    }
    // ==========================================
    // 3. GETTERS (Extraction pour le Repository)
    // ==========================================

    public function getId(): ?int { return $this->id; }
    public function getEmail(): string { return $this->email; }
    public function getPwd(): string { return $this->pwd; }
    public function getLastname(): string { return $this->lastname; }
    public function getFirstname(): string { return $this->firstname; }
    public function getGender(): string { return $this->gender; }
    public function getBirthdate(): string { return $this->birthdate; }
    public function getPhone(): string { return $this->phone; }
    public function getVille(): string { return $this->ville; }
    public function getRue(): string { return $this->rue; }
    public function getPays(): string { return $this->pays; }
    public function getNumrue(): int { return $this->numrue; }
    public function getCodepostal(): int { return $this->codepostal; }
    public function getRoleIdrole(): int { return $this->role_idrole; }
    public function getResetToken(): ?string { return $this->reset_token; }
    public function getResetExpiresAt(): ?string { return $this->reset_expires_at; }
    public function getPictureuser(): ?string { return $this->pictureuser; }
    public function getNewsletterSubscribersId(): ?int { return $this->newsletter_subscribers_id; }
}
