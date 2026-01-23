<?php
namespace App\Controllers;

use App\Core\View;
use App\Repository\HeroProfileRepository;
use App\Repository\VillainProfileRepository;

class EncyclopedieController
{
    private HeroProfileRepository $heroRepository;
    private VillainProfileRepository $villainRepository;

    public function __construct()
    {
        $this->heroRepository = new HeroProfileRepository();
        $this->villainRepository = new VillainProfileRepository();
    }

    public function index(): string
    {
        $heroes = $this->heroRepository->getAllHeroes();
        $villains = $this->villainRepository->getAllVillains();


        return View::render('pages/encyclopedie', [
            'title' => 'Encyclopédie',
            'heroes' => $heroes,
            'villains' => $villains
        ]);
    }
}

