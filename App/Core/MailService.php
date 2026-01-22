<?php
namespace App\Core;

// 1. Définir le chemin vers le dossier libs
$libPath = dirname(__DIR__, 2) . '/libs/PHPMailer/';


require_once $libPath . 'Exception.php';
require_once $libPath . 'PHPMailer.php';
require_once $libPath . 'SMTP.php'; // <--- DOIT être présent pour éviter l'erreur "Undefined constant"

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;
class MailService {
    private PHPMailer $mailer;

    public function __construct()
    {
        $config = require dirname(__DIR__, 2) . '/config/config.php';
        $this->mailer = new PHPMailer(true);

        // Configuration SMTP
        $this->mailer->isSMTP();
        $this->mailer->Host       = $config['smtp_host'];
        $this->mailer->SMTPAuth   = true;
        $this->mailer->Username   = $config['smtp_user'];
        $this->mailer->Password   = $config['smtp_pass'];
        $this->mailer->Port       = $config['smtp_port'];
        $this->mailer->CharSet    = 'UTF-8'; // Pour bien gérer les accents français
        $this->mailer->SMTPAutoTLS = true;   // Active STARTTLS si le serveur l'annonce (compatible Mailtrap)

        // Niveau de debug depuis la config (0 recommandé en prod)
        if (isset($config['smtp_debug'])) {
            $this->mailer->SMTPDebug = (int)$config['smtp_debug'];
            // Sortie de debug vers error_log pour éviter de casser les réponses HTTP
            if ($this->mailer->SMTPDebug > 0) {
                $this->mailer->Debugoutput = static function ($str, $level) {
                    error_log("PHPMailer SMTP [$level]: $str");
                };
            }
        }

        // Choix du chiffrement via la config (tls/ssl/none)
        $secure = $config['smtp_secure'] ?? 'tls';
        if ($secure === 'ssl') {
            $this->mailer->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS; // SMTPS (465)
        } elseif ($secure === 'tls') {
            $this->mailer->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // STARTTLS (587/2525)
        } else {
            // 'none' -> pas de chiffrement explicitement défini
            $this->mailer->SMTPSecure = false;
        }

        // Adresse d'expédition définie dans votre config
        $fromName = $config['site_name'] ?? 'Web 4 Heros';
        $this->mailer->setFrom($config['site_email'], $fromName);
    }

    public function sendEmail(string $to, string $subject, string $content): bool {
        try {
            // On nettoie les adresses précédentes (important si vous envoyez plusieurs mails de suite)
            $this->mailer->clearAddresses();

            $this->mailer->addAddress($to);
            $this->mailer->isHTML(true);
            $this->mailer->Subject = $subject;
            $this->mailer->Body    = $content;
            $this->mailer->AltBody = strip_tags($content);

            return $this->mailer->send();
        } catch (Exception $e) {
            // En cas d'erreur, vous pouvez voir le message avec : echo $e->getMessage();
            error_log('MailService error: ' . $e->getMessage());
            if (!empty($this->mailer->ErrorInfo)) {
                error_log('PHPMailer ErrorInfo: ' . $this->mailer->ErrorInfo);
            }
            return false;
        }
    }
}