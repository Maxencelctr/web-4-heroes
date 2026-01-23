<?php
namespace App\Controllers;

use App\Core\View;
use App\Repository\HeroProfileRepository;

class HomeController
{
    public function index(): string
    {
        $heroRepository = new HeroProfileRepository();
        $heroes = $heroRepository->getAllHeroes();

        return View::render('pages/home', [
            'title'  => 'Accueil',
            'heroes' => $heroes
        ]);
    }
}
