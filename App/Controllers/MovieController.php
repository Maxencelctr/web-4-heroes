<?php
namespace App\Controllers;

use App\Core\View;
use App\Repository\MovieRepository;

class MovieController {
    public function index() {
        $config = require dirname(__DIR__, 2) . '/config/config.php';
        $repo = new MovieRepository($config['tmdb_key']);

        $movies = $repo->searchSuperheroMovies();

        return View::render('pages/movies', [
            'title' => 'Films de Super-Héros',
            'movies' => $movies
        ]);
    }
}