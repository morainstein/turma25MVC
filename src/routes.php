<?php

use Morainstein\Mvc\Controllers\UsuarioController;

return [
    '/usuario|GET' => [UsuarioController::class, 'index'],
    '/usuario/home|GET' => [UsuarioController::class, 'home'],
    '/usuario/create|GET' => [UsuarioController::class, 'create'],
    '/usuario|POST' => [UsuarioController::class, 'store'],
    '/usuario/nova|GET' => [UsuarioController::class, 'nova'],
];