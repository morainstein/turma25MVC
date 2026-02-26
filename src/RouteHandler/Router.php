<?php

namespace Morainstein\Mvc\RouteHandler;

class Router
{
    static private array $getRoutes;
    static private array $postRoutes;

    static public function get(string $path, string $controllerName, string $controllerMethod): void
    {
        self::$getRoutes[$path] = [$controllerName, $controllerMethod];
    }

    static public function post(string $path, string $controllerName, string $controllerMethod): void
    {
        self::$postRoutes[$path] = [$controllerName, $controllerMethod];
    }

    static public function realize()
    {
        $path = $_SERVER['PATH_INFO'] ?? '/';
        $method = $_SERVER['REQUEST_METHOD'];

        if ($method === 'GET') {
            $routes = self::$getRoutes;
        } else if ($method === 'POST') {
            $routes = self::$postRoutes;
        } else {
            http_response_code(405);
            return;
        }

        if (!array_key_exists($path, $routes)) {
            http_response_code(404);
            return;
        }

        $controllerName = $routes[$path][0];
        $controllerMethod = $routes[$path][1];

        $controller = new $controllerName();
        $controller->$controllerMethod();
    }
}