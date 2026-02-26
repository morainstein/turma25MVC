<?php

use Morainstein\Mvc\Controllers\UsuarioController;
use Morainstein\Mvc\RouteHandler\Router;

Router::get('/usuario', UsuarioController::class, 'index');
Router::get('/usuario/home', UsuarioController::class, 'home');
Router::get('/usuario/create', UsuarioController::class, 'create');
Router::post('/usuario', UsuarioController::class, 'store');
Router::get('/usuario/nova', UsuarioController::class, 'nova');
