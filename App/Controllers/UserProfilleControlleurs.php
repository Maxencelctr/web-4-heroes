<?php
namespace App\Controllers;

use App\Core\View;
use App\Repository\UserRepository;
use PDO;

class UserProfilleControlleurs
{
    private UserRepository $userRepository;

    public function __construct()
    {
        $this->userRepository = new UserRepository();
    }

    public function svp(): void
    {
        // Vérifier connexion
        if (!isset($_SESSION['user']) && !isset($_SESSION['id'])) {
            header('Location: /web-4-heros/login');
            exit;
        }

        $userId = isset($_SESSION['user']['id'])
            ? (int) $_SESSION['user']['id']
            : (int) $_SESSION['id'];

        $config = require __DIR__ . '/../../config/config.php';

        $pdo = new PDO(
            "mysql:host={$config['db_host']};dbname={$config['db_name']};port={$config['db_port']};charset=utf8",
            $config['db_user'],
            $config['db_pass'],
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );

        /* ================= STATS ================= */

        // Total utilisateurs
        $totalUsers = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();

        // Villes couvertes
        $totalVilles = $pdo->query("
            SELECT COUNT(DISTINCT ville)
            FROM users
            WHERE ville IS NOT NULL AND ville != ''
        ")->fetchColumn();

        // Incidents réussis
        $interventionsReussies = $pdo->query("
            SELECT COUNT(*) 
            FROM incidents 
            WHERE success = 'réussite'
        ")->fetchColumn();

        // Note moyenne
        $noteMoyenne = 4.8;

        // Récupérer l'utilisateur
        $user = $this->userRepository->findById($userId);

        /* ================= INCIDENTS EN COURS ================= */

        $stmt = $pdo->query("
            SELECT 
                i.id,
                ty.typecol AS type,
                CONCAT(i.rue, ' ', i.numrue, ', ', i.city) AS lieu,
                vp.name AS villain,
                u.lastname AS hero
            FROM incidents i
            LEFT JOIN type ty ON i.type_idtype = ty.idtype
            LEFT JOIN villain_profile vp ON i.villain_profile_id = vp.id
            LEFT JOIN users u ON i.users_id = u.id
            WHERE i.status IN ('open', 'progress')  -- uniquement incidents en cours
            ORDER BY i.date DESC
            LIMIT 5
        ");

        $interventions = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Afficher la vue
        echo View::render('pages/userprofille', [
            'title' => 'Mon espace citoyen',
            'user' => $user,
            'totalUsers' => $totalUsers,
            'totalVilles' => $totalVilles,
            'interventionsReussies' => $interventionsReussies,
            'noteMoyenne' => $noteMoyenne,
            'interventions' => $interventions
        ]);
    }
}
