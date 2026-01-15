<?php
namespace App\Controllers;

use App\Core\View;

class CitoyensController
{
    public function index(): string
    {
        return View::render('pages/citoyens', [
            'title' => 'Citoyens'
        ]);
    }
}
