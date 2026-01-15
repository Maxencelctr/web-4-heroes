<?php

class NewsletterController
{
    private NewsletterRepository $newsletterRepository;

    public function __construct(NewsletterRepository $newsletterRepository)
    {
        $this->newsletterRepository = $newsletterRepository;
    }

    public function subscribe()
    {
        file_put_contents(__DIR__ . '/../../debug.log', 
            date('Y-m-d H:i:s') . " - subscribe() appelé\n", 
            FILE_APPEND
        );
        
        file_put_contents(__DIR__ . '/../../debug.log', 
            "REQUEST_METHOD: " . $_SERVER['REQUEST_METHOD'] . "\n", 
            FILE_APPEND
        );
        
        file_put_contents(__DIR__ . '/../../debug.log', 
            "POST: " . print_r($_POST, true) . "\n", 
            FILE_APPEND
        );

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            file_put_contents(__DIR__ . '/../../debug.log', "ERREUR: Pas en POST\n", FILE_APPEND);
            http_response_code(405);
            die("Méthode non autorisée");
        }

        if (!isset($_POST['email']) || empty($_POST['email'])) {
            file_put_contents(__DIR__ . '/../../debug.log', "ERREUR: Email non reçu\n", FILE_APPEND);
            http_response_code(400);
            die("Email non reçu");
        }

        $email = filter_var(trim($_POST['email']), FILTER_VALIDATE_EMAIL);
        
        file_put_contents(__DIR__ . '/../../debug.log', 
            "Email validé: " . ($email ?: "INVALIDE") . "\n", 
            FILE_APPEND
        );
        
        if (!$email) {
            http_response_code(400);
            die("Email invalide");
        }

        if ($this->newsletterRepository->emailExists($email)) {
            file_put_contents(__DIR__ . '/../../debug.log', "Email déjà inscrit\n", FILE_APPEND);
            http_response_code(409);
            die("Cet email est déjà inscrit");
        }
        try {
            if ($this->newsletterRepository->addEmail($email)) {
                file_put_contents(__DIR__ . '/../../debug.log', "SUCCESS: Email $email inséré\n\n", FILE_APPEND);
                http_response_code(200);
                echo "Inscription réussie ! Merci de vous être abonné.";
            }
        } catch (Exception $e) {
            file_put_contents(__DIR__ . '/../../debug.log', "EXCEPTION: " . $e->getMessage() . "\n\n", FILE_APPEND);
            http_response_code(500);
            die("Erreur lors de l'inscription : " . $e->getMessage());
        }
    }
}