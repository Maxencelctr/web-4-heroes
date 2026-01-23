<?php
namespace App\Controllers;

use App\Core\View;
use App\Repository\MovieRepository;

class MovieController {
    public function index() {
        $tmdb = new \App\Core\TmdbService();

        // IDs combinés de Marvel (420, 7505) et DC (429, 9993, 195576)
        $companyIds = '420|7505|429|9993|195576';


        $data = $tmdb->get('discover/movie', [
            'with_companies' => $companyIds,
            'sort_by' => 'release_date.desc', // Les plus récents en premier
            'include_adult' => false
        ]);

        $movies = $data['results'] ?? [];

        return \App\Core\View::render('pages/movies', [
            'title' => 'Univers Marvel & DC',
            'movies' => $movies
        ]);
    }


    public function json() {
        $config = require dirname(__DIR__, 2) . '/config/config.php';
        $repo = new MovieRepository($config['tmdb_key']);

        $movies = $repo->searchSuperheroMovies();

        // En-têtes JSON
        header('Content-Type: application/json; charset=utf-8');


        return json_encode([
            'success' => true,
            'count' => is_array($movies) ? count($movies) : 0,
            'results' => $movies,
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
}