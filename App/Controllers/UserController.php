<?php
namespace App\Controllers;

// Chargement des classes sans espace de noms via require_once
require_once dirname(__DIR__) . '/Core/User.php';
require_once dirname(__DIR__) . '/Core/Form.php';
require_once dirname(__DIR__) . '/Repository/UserRepository.php';

use App\Core\Form;
use App\Core\View;

class UserController {
    /** @var \UserRepository|null */
    private $repo = null;

    public function __construct() {
        // Pas d'injection via le Router, on initialisera le repository à la volée si nécessaire
    }

    /**
     * Gestion de l'inscription
     */
    public function register(): string {
        // Affichage du formulaire en GET
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return View::render('pages/inscription', [
                'title' => 'Inscription'
            ]);
        }

        // Traitement du POST
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Liste des champs à vérifier avec ta méthode Form::validate
            $fields = ['email', 'password', 'firstname', 'lastname', 'gender', 'birthdate', 'ville', 'rue', 'numrue', 'pays', 'codepostal'];

            if (Form::validate($_POST, $fields)) {
                $user = new \User();
                try {
                    $user->setFirstname($_POST['firstname']);
                    $user->setLastname($_POST['lastname']);
                    $user->setEmail($_POST['email']);
                    $user->setPwd($_POST['password']);
                    $user->setGender($_POST['gender']);
                    $user->setBirthdate($_POST['birthdate']);
                    $user->setPhone($_POST['phone'] ?? '');
                    $user->setVille($_POST['ville']);
                    $user->setRue($_POST['rue']);
                    $user->setNumrue((int)$_POST['numrue']);
                    $user->setPays($_POST['pays']);
                    $user->setCodepostal((int)$_POST['codepostal']);

                    // Initialisation lazy du repository avec PDO local
                    if ($this->repo === null) {
                        $config = require dirname(__DIR__, 2) . '/config/config.php';
                        $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', $config['db_host'], $config['db_port'], $config['db_name']);
                        $pdo = new \PDO($dsn, $config['db_user'], $config['db_pass'], [
                            \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
                            \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
                        ]);
                        $this->repo = new \UserRepository($pdo);
                    }

                    if ($this->repo->save($user)) {
                        return View::render('pages/account_created', [
                            'title' => 'Compte créé'
                        ]);
                    }
                } catch (\Exception $e) {
                    // En cas d'erreur, on ré-affiche le formulaire
                    return View::render('pages/inscription', [
                        'title' => 'Inscription',
                        'error' => $e->getMessage()
                    ]);
                }
            } else {
                return View::render('pages/inscription', [
                    'title' => 'Inscription',
                    'error' => "Tous les champs obligatoires ne sont pas remplis."
                ]);
            }
        }

        // Par défaut, on réaffiche le formulaire
        return View::render('pages/inscription', [
            'title' => 'Inscription'
        ]);
    }
    public function login(): string {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (Form::validate($_POST, ['email', 'password'])) {
                $user = $this->getRepo()->findByEmail($_POST['email']);

                // password_verify compare le texte clair avec le hash de la BDD
                if ($user && password_verify($_POST['password'], $user->getPwd())) {
                    // Initialisation de la session
                    $_SESSION['user'] = [
                        'id' => $user->getId(),
                        'firstname' => $user->getFirstname(),
                        'role' => $user->getRole()
                    ];

                    // Redirection vers l'accueil
                    header('Location: /web-4-heros/');
                    exit;
                } else {
                    $error = "Identifiants invalides.";
                }
            }
        }

        return View::render('pages/login', [
            'title' => 'Connexion',
            'error' => $error ?? null
        ]);
    }

    /**
     * Étape 1 : Demande de mot de passe oublié
     */
    public function forgotPassword() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (Form::validate($_POST, ['email'])) {
                $email = $_POST['email'];
                $user = $this->repo ? $this->repo->findByEmail($email) : null;

                if ($user) {
                    // Génération du token et expiration (1h)
                    $token = bin2hex(random_bytes(32));
                    $date = new \DateTime();
                    $date->modify('+1 hour');
                    $expiry = $date->format('Y-m-d H:i:s');

                    if ($this->repo->setResetToken($email, $token, $expiry)) {
                        $link = "index.php?page=reset_password&token=" . $token;
                        echo "Lien de réinitialisation généré (valide 1h) : <a href='$link'>Cliquez ici</a>";
                    }
                } else {
                    echo "Aucun compte n'est associé à cet email.";
                }
            }
        }
    }

    /**
     * Étape 2 : Formulaire de changement effectif du mot de passe
     */
    public function resetPassword() {
        $token = $_GET['token'] ?? null;
        if (!$token) die("Jeton de sécurité manquant.");

        // On vérifie si le jeton existe en BDD
        $userData = $this->repo ? $this->repo->findByToken($token) : null;
        if (!$userData) die("Jeton invalide.");

        // Vérification de l'expiration (1h)
        $now = new \DateTime();
        $expiry = new \DateTime($userData['reset_expires_at']);
        if ($now > $expiry) die("Ce lien a expiré.");

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (Form::validate($_POST, ['password', 'confirm_password'])) {
                if ($_POST['password'] === $_POST['confirm_password']) {

                    $hashedPwd = password_hash($_POST['password'], PASSWORD_DEFAULT);

                    if ($this->repo && $this->repo->updatePassword((int)$userData['id'], $hashedPwd)) {
                        echo "Mot de passe mis à jour ! Vous pouvez vous connecter.";
                    }
                } else {
                    echo "Les mots de passe ne correspondent pas.";
                }
            }
        }
    }
}