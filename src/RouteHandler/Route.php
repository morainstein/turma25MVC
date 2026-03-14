<?php

namespace Morainstein\Mvc\RouteHandler;

use Morainstein\Mvc\Controllers\Controller;
use Morainstein\Mvc\Middlewares\Middleware;

class Route
{
    private Controller $controller;
    private string $controllerMethod;
    private array $middlewares;

    public function __construct(Controller $controller, $controllerMethod)
    {
        $this->controller = $controller;
        $this->controllerMethod = $controllerMethod;
    }

    public function addMiddleware(string $middleware): Route
    {
        $this->middlewares[] = new $middleware;
        return $this;        
    }

    public function realize()
    {
        if(!empty($this->middlewares)){
            foreach($this->middlewares as $middleware){
                $middleware->realize();
            }
        }

        $controllerMethod = $this->controllerMethod;
        $this->controller->$controllerMethod();
    }
}