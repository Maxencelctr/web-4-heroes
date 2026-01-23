<?php
// App/Repository/NewsletterRepository.php
class NewsletterRepository
{
    private mysqli $conn;

    public function __construct(mysqli $conn)
    {
        $this->conn = $conn;
    }

    public function addEmail(string $email): bool
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO newsletter_subscribers (email, subscribed_at) VALUES (?, NOW())"
        );
        
        if (!$stmt) {
            die("Erreur prepare : " . $this->conn->error);
        }
        
        $stmt->bind_param("s", $email);
        
        if (!$stmt->execute()) {
            die("Erreur execute : " . $stmt->error);
        }
        
        $stmt->close();
        return true;
    }

    public function emailExists(string $email): bool
    {
        $stmt = $this->conn->prepare(
            "SELECT id FROM newsletter_subscribers WHERE email = ?"
        );
        
        if (!$stmt) {
            die("Erreur prepare : " . $this->conn->error);
        }
        
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        
        $exists = $stmt->num_rows > 0;
        $stmt->close();
        
        return $exists;
    }
} // ← Cette accolade manquait !