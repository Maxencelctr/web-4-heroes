<?php
namespace App\Controllers;

use App\Core\View;
class IncidentController
{
    public function show(): string
    {
        return View::render('pages/incident', [
            'title' => 'Déclarer un incident',
        ]);
    }
    public function submit(): string
    {
        $name = $_POST['name'] ?? '';
        $description = $_POST['description'] ?? '';
        if (empty($name) || empty($description)) {
            return View::render('pages/incident', [
                'title' => 'Déclarer un incident',
                'error' => 'Tous les champs sont obligatoires',
            ]);
        }
        return View::render('pages/account_created', [
            'message' => 'Incident enregistré avec succès',
        ]);
    }
}
