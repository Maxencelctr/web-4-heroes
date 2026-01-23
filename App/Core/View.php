<?php
namespace App\Core;
class View
{
    public static function render(string $view, array $data = []): string
    {
        $basePath = __DIR__ . '/../../views/';

        $viewFile = $basePath . $view . '.php';
        if (!file_exists($viewFile)) {
            throw new RuntimeException("Vue introuvable : $viewFile");
        }

        extract($data);

        ob_start();
        require $basePath . 'layouts/header.php';
        require $viewFile;
        require $basePath . 'layouts/footer.php';
        return ob_get_clean();
    }
}
