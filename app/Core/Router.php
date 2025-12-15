<?php

namespace App\Core;

class Router
{
    protected $routes = [];
    protected $request;

    public function __construct()
    {
        // Mezcla GET y POST
        $this->request = $_REQUEST ?? [];
    }

    public function get($path, $callback)
    {
        $this->routes['GET'][$this->normalizePath($path)] = $callback;
    }

    public function post($path, $callback)
    {
        $this->routes['POST'][$this->normalizePath($path)] = $callback;
    }

    private function normalizePath($path)
    {
        $path = '/' . trim($path, '/');
        if ($path !== '/' && substr($path, -1) === '/') {
            $path = rtrim($path, '/');
        }
        return $path;
    }

    public function resolve()
    {
        $path = $_SERVER['REQUEST_URI'] ?? '/';
        $position = strpos($path, '?');

        if ($position !== false) {
            $path = substr($path, 0, $position);
        }

        $basePath = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
        if ($basePath !== '/' && strpos($path, $basePath) === 0) {
            $path = substr($path, strlen($basePath));
        }

        $path = $this->normalizePath($path);
        $method = $_SERVER['REQUEST_METHOD'];
        $callback = $this->routes[$method][$path] ?? false;

        if ($callback === false) {
            http_response_code(404);
            echo "🔴 Error 404 — Ruta no encontrada: <b>$path</b>";
            exit;
        }

        if (is_array($callback)) {
            $controller = new $callback[0]();
            $callback[0] = $controller;
            return call_user_func($callback, $this->request);
        }

        if (is_string($callback)) {
            return $this->renderView($callback);
        }

        return call_user_func($callback, $this->request);
    }

    public function renderView($view, $params = [])
    {
        foreach ($params as $key => $value) {
            $$key = $value;
        }

        $file = __DIR__ . "/../Views/$view.php";
        if (!file_exists($file)) {
            die("🔴 View not found: $file");
        }

        ob_start();
        include $file;
        return ob_get_clean();
    }
}
