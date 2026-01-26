<?php
namespace App\Controllers;

use App\Core\View;
use App\Core\Form;
use App\Repository\InterventionRepository;
use App\Repository\ReviewRepository;
use App\Repository\IncidentRepository;

class ReviewControllers
{
    private InterventionRepository $interventionRepository;
    private ReviewRepository $reviewRepository;
    private IncidentRepository $incidentRepository;

    public function __construct()
    {
        $this->interventionRepository = new InterventionRepository();
        $this->reviewRepository = new ReviewRepository();
        $this->incidentRepository = new IncidentRepository();
    }

    // Page review avec formulaire
    public function review(): string
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Vérifier si l'utilisateur est connecté
        if (!isset($_SESSION['user'])) {
            http_response_code(403);
            return View::render('pages/403', [
                'title' => 'Accès refusé',
                'message' => 'Vous devez être connecté.'
            ]);
        }

        $roleId = (int) $_SESSION['user']['role_idrole'];
        if (!in_array($roleId, [1,2], true)) {
            http_response_code(403);
            return View::render('pages/403', [
                'title' => 'Accès refusé',
                'message' => 'Seul hero peut accéder à cette page.'
            ]);
        }

        // Récupérer l'ID de l'intervention via GET
        $interventionId = (int)($_GET['id'] ?? 0);
        if (!$interventionId) {
            http_response_code(404);
            return View::render('pages/404', [
                'title' => 'Introuvable',
                'message' => 'Intervention introuvable.'
            ]);
        }

        // Récupérer l'intervention
        $intervention = $this->interventionRepository->findById($interventionId);
        if (!$intervention) {
            http_response_code(404);
            return View::render('pages/404', [
                'title' => 'Introuvable',
                'message' => 'Intervention introuvable.'
            ]);
        }

        // Si le formulaire est soumis
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && Form::validate($_POST, ['review_note'])) {
            // Créer la review
            $reviewId = $this->reviewRepository->create($_POST['review_note']);

            // Fermer l'intervention et lier le review
            $this->interventionRepository->update($interventionId, [
                'status' => 'close',
                'date_close' => date('Y-m-d H:i:s'),
                'review_idreview' => $reviewId
            ]);

            // Fermer l'incident associé
            $incidentId = $intervention['incidents_id'] ?? null;
            if ($incidentId) {
                $this->incidentRepository->updateStatus($incidentId, 'close');
            }

            // Redirection après succès
            header('Location: /heroprofilincident');
            exit;
        }

        // Affichage du formulaire
        return View::render('pages/review_form', [
            'title' => 'Review Intervention',
            'intervention' => $intervention
        ]);
    }
}
