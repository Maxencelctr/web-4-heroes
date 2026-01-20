<?php
namespace App\Controllers;

use App\Core\View;
use App\Repository\IncidentRepository;

class IncidentActionController
{
    private IncidentRepository $repository;

    public function __construct()
    {
        $this->repository = new IncidentRepository();
    }

    // Modifier un incident
    public function edit(int $id)
    {
        $incident = $this->repository->find($id);
        if (!$incident) {
            echo "Incident non trouvé.";
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $_POST;
            if ($this->repository->update($id, $data)) {
                header("Location: /incident");
                exit;
            } else {
                echo "Erreur lors de la mise à jour.";
            }
        }

        echo View::render('pages/incidentmodif', ['incident' => $incident]);
    }

    // Supprimer un incident
    public function delete(int $id)
    {
        if ($this->repository->delete($id)) {
            header("Location: /incident");
            exit;
        } else {
            echo "Erreur lors de la suppression.";
        }
    }
}
