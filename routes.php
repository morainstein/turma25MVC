<?php

use Morainstein\Mvc\Controllers\UserController;
use Morainstein\Mvc\Middlewares\ValidaFormUserCreateMiddleware;
use Morainstein\Mvc\Middlewares\VerifyLoginMiddleware;
use Morainstein\Mvc\RouteHandler\Router;


Router::get('/usuario', UserController::class, 'index')
    ->addMiddleware(VerifyLoginMiddleware::class);

Router::get('/usuario/create', UserController::class, 'create');
    
Router::post('/usuario', UserController::class, 'store')
    ->addMiddleware(ValidaFormUserCreateMiddleware::class);

Router::get('/',UserController::class, 'boasVindas')
    ->addMiddleware(VerifyLoginMiddleware::class);

Router::get('/login',UserController::class,'formLogin');
Router::post('/login',UserController::class,'loginInFact');
Router::get('/logout',UserController::class,'logout');