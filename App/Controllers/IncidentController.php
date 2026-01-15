<?php
namespace App\Controllers;

use App\Core\View;
class IncidentController
{
    /**
     * Affiche la page incident (GET)
     */
    public function show(): string
    {
        return View::render('pages/incident', [
            'title' => 'Déclarer un incident',
        ]);
    }

    /**
     * Traite le formulaire incident (POST)
     */
    public function submit(): string
    {
        $name = $_POST['name'] ?? '';
        $description = $_POST['description'] ?? '';

        // Exemple : validation simple
        if (empty($name) || empty($description)) {
            return View::render('pages/incident', [
                'title' => 'Déclarer un incident',
                'error' => 'Tous les champs sont obligatoires',
            ]);
        }

        // Ici tu pourras appeler un Repository
        // (new IncidentRepository())->save($name, $description);

        return View::render('pages/account_created', [
            'message' => 'Incident enregistré avec succès',
        ]);
    }
}
