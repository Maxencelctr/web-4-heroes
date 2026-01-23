<?php
namespace App\Controllers;

use App\Repository\IncidentRepository;
use App\Core\View;

class IncidentActionController
{
    private IncidentRepository $incidentRepository;

    public function __construct()
    {
        $this->incidentRepository = new IncidentRepository();
    }

    // Affiche le formulaire
    public function edit(): string
    {
        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) {
            http_response_code(400);
            return 'ID invalide';
        }

        $incident = $this->incidentRepository->find($id);
        if (!$incident) {
            http_response_code(404);
            return 'Incident introuvable';
        }

        return View::render('pages/incident_edit', [
            'incident' => $incident
        ]);
    }

    // Met à jour l’incident (POST)
    public function update(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) {
            http_response_code(400);
            echo 'ID invalide';
            return;
        }

        $data = $_POST;

        $this->incidentRepository->update($id, $data);

        header('Location: /web-4-heros/gestionincident');
        exit;
    }

    public function delete(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        if ($id > 0) {
            $this->incidentRepository->delete($id);
        }

        header('Location: /web-4-heros/gestionincident');
        exit;
    }
}
