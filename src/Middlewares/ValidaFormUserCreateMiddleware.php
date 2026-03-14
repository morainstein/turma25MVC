<?php

namespace Morainstein\Mvc\Middlewares;

class ValidaFormUserCreateMiddleware implements Middleware
{
    public function realize()
    {
        if($_POST['nome'] == ''){
            addFlashMsg('Nome do usuário não foi inserido');
        }
        if($_POST['email'] == ''){
            addFlashMsg('Email do usuário não foi inserido');
        }  
    }
}