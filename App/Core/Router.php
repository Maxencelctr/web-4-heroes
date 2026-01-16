<?php
namespace App\Core;

/**
 * Classe Router
 * Gère l'enregistrement des routes et la distribution des requêtes HTTP
 */
class Router
{
    /**
     * Tableau des routes, organisées par méthode HTTP
     */
    private array $routes = [
        'GET' => [],
        'POST' => [],
    ];

    /**
     * Enregistre une route GET
     *
     * @param string $path    URL de la route
     * @param mixed  $handler Fonction ou contrôleur associé
     */
    public function get(string $path, $handler): void
    {
        // Normalisation du chemin avant enregistrement
        $this->routes['GET'][$this->normalize($path)] = $handler;
    }

    /**
     * Enregistre une route POST
     *
     * @param string $path
     * @param mixed  $handler
     */
    public function post(string $path, $handler): void
    {
        $this->routes['POST'][$this->normalize($path)] = $handler;
    }

    /**
     * Analyse l'URL et appelle le bon handler
     *
     * @param string $uri    URI complète (ex: /web-4-heros/login)
     * @param string $method Méthode HTTP (GET, POST, etc.)
     */
    public function dispatch(string $uri, string $method): void
    {
        // Extraction du chemin depuis l'URL
        $path = parse_url($uri, PHP_URL_PATH);

        // Sécurité : si le chemin est invalide, on retourne "/"
        $path = $path === false || $path === null ? '/' : $path;

        // 🔥 Suppression du dossier racine du projet (ex: /web-4-heros)
        $baseFolder = '/web-4-heros';
        if (str_starts_with($path, $baseFolder)) {
            $path = substr($path, strlen($baseFolder));
        }

        // Normalisation du chemin et de la méthode HTTP
        $path = $this->normalize($path);
        $method = strtoupper($method);

        // Récupération du handler correspondant
        $handler = $this->routes[$method][$path] ?? null;

        // Route inexistante → 404
        if ($handler === null) {
            http_response_code(404);
            echo "404 - Route introuvable";
            return;
        }

        // Cas 1 : handler = fonction anonyme ou callable
        if (is_callable($handler)) {
            echo call_user_func($handler);
            return;
        }

        // Cas 2 : handler = [Controller::class, 'method']
        if (is_array($handler) && count($handler) === 2) {
            [$controllerClass, $action] = $handler;

            // Vérifie que le contrôleur existe
            if (!class_exists($controllerClass)) {
                http_response_code(500);
                echo "Controller introuvable";
                return;
            }

            // Instanciation du contrôleur
            $controller = new $controllerClass();

            // Vérifie que la méthode existe
            if (!method_exists($controller, $action)) {
                http_response_code(500);
                echo "Action introuvable";
                return;
            }

            // Appel de l'action du contrôleur
            echo $controller->$action();
            return;
        }

        // Handler invalide
        http_response_code(500);
        echo "Handler invalide";
    }

    /**
     * Normalise un chemin d'URL
     * - Ajoute un "/" au début
     * - Supprime les "/" finaux
     *
     * @param string $path
     * @return string
     */
    private function normalize(string $path): string
    {
        $path = '/' . trim($path, '/');
        return $path === '/' ? '/' : rtrim($path, '/');
    }
}
