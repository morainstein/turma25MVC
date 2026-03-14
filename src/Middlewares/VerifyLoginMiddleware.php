<?php

namespace Morainstein\Mvc\Middlewares;

class VerifyLoginMiddleware implements Middleware
{
    public function realize()
    {
        if(!isset($_SESSION['nome'])){
            redirectTo('login');
        }
    }
}