<?php
namespace App\Core;

class TmdbService {
    private string $apiKey;
    private string $baseUrl;

    public function __construct() {
        $config = require dirname(__DIR__, 2) . '/config/config.php';
        // Compatibilité: accepter soit 'tmdb_api_key' (nouveau), soit 'tmdb_key' (ancien)
        $this->apiKey = $config['tmdb_api_key']
            ?? $config['tmdb_key']
            ?? '';
        // Base URL par défaut si non présente dans la config
        $this->baseUrl = $config['tmdb_base_url']
            ?? 'https://api.themoviedb.org/3/';
    }

    public function get(string $endpoint, array $params = []): ?array {
        // Si la clé API est absente, retourner un tableau vide pour éviter les notices côté vue
        if (empty($this->apiKey)) {
            return [];
        }

        $params['api_key'] = $this->apiKey;
        $params['language'] = 'fr-FR';

        $url = $this->baseUrl . $endpoint . '?' . http_build_query($params);

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

        $response = curl_exec($ch);

        // Gestion d'erreurs cURL
        if ($response === false) {
            curl_close($ch);
            return [];
        }

        curl_close($ch);

        $decoded = json_decode($response, true);
        // Si la réponse n'est pas du JSON valide, retourner un tableau vide
        return is_array($decoded) ? $decoded : [];
    }
}
