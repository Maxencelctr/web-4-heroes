<?php
namespace App\Controllers;

use App\Core\View;

class HomeController
{
    public function index(): string
    {
        return View::render('pages/home', [
            'title' => 'Accueil'
        ]);
    }
}
