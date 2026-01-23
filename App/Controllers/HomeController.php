<?php
namespace App\Controllers;

use App\Core\View;
 
class HomeController {
    public function index(): string {
        // Page d'accueil simple
        return View::render('pages/home', [
            'title' => 'Accueil'
        ]);
    }
}