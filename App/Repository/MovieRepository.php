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

        // Contexte avec timeout pour éviter les blocages
        $context = stream_context_create([
            'http' => [
                'method' => 'GET',
                'timeout' => 5,
                'ignore_errors' => true,
                'header' => [
                    'Accept: application/json',
                ],
            ],
            'ssl' => [
                'verify_peer' => true,
                'verify_peer_name' => true,
            ],
        ]);

        $response = @file_get_contents($url, false, $context);
        if ($response === false || $response === null) {
            return [];
        }

        $data = json_decode($response, true);
        if (!is_array($data)) {
            return [];
        }

        return $data['results'] ?? [];
    }
}