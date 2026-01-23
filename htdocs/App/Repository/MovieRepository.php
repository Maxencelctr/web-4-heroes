<?php
namespace App\Repository;

class MovieRepository {
    private string $apiKey;
    private string $baseUrl = "https://api.themoviedb.org/3";

    public function __construct(string $apiKey) {
        $this->apiKey = $apiKey;
    }

    public function searchSuperheroMovies(): array {
        // Endpoint pour rechercher des films
        $url = "{$this->baseUrl}/search/movie?api_key={$this->apiKey}&query=superhero&language=fr-FR";

        $response = file_get_contents($url);
        $data = json_decode($response, true); // Conversion JSON en tableau

        return $data['results'] ?? [];
    }
}