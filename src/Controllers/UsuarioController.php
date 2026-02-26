<?php

namespace Morainstein\Mvc\Controllers;

class UsuarioController extends Controller
{
    public function home()
    {
        include_once __DIR__ . '/../../views/home.php';
    }

    public function nova()
    {
        echo "nova rota";
    }

    public function index()
    {

        $usuarios = [
            'Wagner',
            'José',
            'Maria',
            'João',
            'Ana',
            'Carlos',
        ];


        foreach ($usuarios as $usuario) :?>

            <h2><?= $usuario ?></h2>

        <?php endforeach;
    }

    public function create()
    {
        include_once __DIR__ . '/../../views/formCreateUser.php';
    }

    public function store()
    {
        
        // VALIDAÇÃO

        // SALVAR NO BANCO DE DADOS (MODEL)

        // INSERIR VIEW
        dd($_POST);
    }
}