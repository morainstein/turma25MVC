<?php

require_once __DIR__ . '/../vendor/autoload.php';

$caminho = $_SERVER['PATH_INFO'] ?? '/';
$metodo = $_SERVER['REQUEST_METHOD'] ;

$routes = include_once __DIR__ . '/../src/routes.php';

$requestRoute = $caminho . '|' . $metodo;

if(!array_key_exists($requestRoute,$routes)){
    http_response_code(404);
}else{
    $controller = new $routes[$requestRoute][0]();
    $func = $routes[$requestRoute][1];
    $controller->$func();
}

