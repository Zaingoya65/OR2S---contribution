<?php

namespace App\Core;

class Controller
{
    protected function render($view, $data = [])
    {
        extract($data);

        $viewFile = __DIR__ . '/../Views/' . $view . '.php';

        if (file_exists($viewFile)) {
            // Check if we prefer a modular layout or standalone
            // For now, we assume a main layout wrapper
            ob_start();
            require $viewFile;
            $content = ob_get_clean();

            require __DIR__ . '/../Views/layouts/main.php';
        } else {
            die("View $view not found!");
        }
    }
    
    // Helper to redirect
    protected function redirect($url)
    {
        header("Location: $url");
        exit;
    }
}
