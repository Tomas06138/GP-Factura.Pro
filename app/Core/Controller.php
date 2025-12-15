<?php

namespace App\Core;

class Controller
{
    public function view($view, $params = [])
    {
        // Extract params to make them available as variables in the view
        extract($params, EXTR_SKIP);

        // Build the view path
        $viewPath = __DIR__ . "/../Views/$view.php";

        // Check if view exists
        if (!file_exists($viewPath)) {
            die("View not found: $viewPath");
        }

        // Include the view file
        require $viewPath;
    }

    public function redirect($url)
    {
        header("Location: " . BASE_URL . $url);
        exit;
    }
}
