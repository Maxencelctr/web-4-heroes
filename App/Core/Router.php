<?php
namespace App\Core;

class Router
{
    private array $routes = [
        'GET' => [],
        'POST' => [],
    ];

    public function get(string $path, $handler): void
    {
        $this->routes['GET'][$this->normalize($path)] = $handler;
    }

    public function post(string $path, $handler): void
    {
        $this->routes['POST'][$this->normalize($path)] = $handler;
    }

    public function dispatch(string $uri, string $method): void
    {
        $path = parse_url($uri, PHP_URL_PATH);
        $path = $path === false || $path === null ? '/' : $path;

        // 🔥 SUPPRIMER LE DOSSIER PROJET
        $baseFolder = '/web-4-heros';
        if (str_starts_with($path, $baseFolder)) {
            $path = substr($path, strlen($baseFolder));
        }

        $path = $this->normalize($path);
        $method = strtoupper($method);

        $handler = $this->routes[$method][$path] ?? null;


        if ($handler === null) {
            http_response_code(404);
            echo "404 - Route introuvable";
            return;
        }

        if (is_callable($handler)) {
            echo call_user_func($handler);
            return;
        }

        if (is_array($handler) && count($handler) === 2) {
            [$controllerClass, $action] = $handler;

            if (!class_exists($controllerClass)) {
                http_response_code(500);
                echo "Controller introuvable";
                return;
            }

            $controller = new $controllerClass();

            if (!method_exists($controller, $action)) {
                http_response_code(500);
                echo "Action introuvable";
                return;
            }

            echo $controller->$action();
            return;
        }

        http_response_code(500);
        echo "Handler invalide";
    }

    private function normalize(string $path): string
    {
        $path = '/' . trim($path, '/');
        return $path === '/' ? '/' : rtrim($path, '/');
    }
}
