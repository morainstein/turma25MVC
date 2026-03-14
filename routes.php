<?php

use Morainstein\Mvc\Controllers\UserController;
use Morainstein\Mvc\RouteHandler\Router;


Router::get('/usuario', UserController::class, 'index');
Router::get('/usuario/create', UserController::class, 'create');
Router::post('/usuario', UserController::class, 'store');
Router::get('/',UserController::class, 'boasVindas');