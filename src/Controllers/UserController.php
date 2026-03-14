<?php

namespace Morainstein\Mvc\Controllers;

use Morainstein\Mvc\Models\Entities\User;
use Morainstein\Mvc\Models\Repositories\UserRepository;

class UserController extends Controller
{
    private UserRepository $repository;

    public function __construct() {
        $this->repository = new UserRepository();
    }


    public function boasVindas()
    {
        echo "<h1>Seja bem vindo ao meu site</h1><br>";
        echo "<p>clique <a href='/usuario/create'>aqui</a> para cadastrar um usuário</p><br>";
        echo "<p>Para visualizar os usuários cadastrados, clique <a href='/usuario'>aqui</a></p>";
    }

    public function index()
    {
        $users = $this->repository->all();
        
        view('home',['users' => $users]);
    }

    public function create()
    {
        view('formCreateUser');
    }

    public function store()
    {
        if($_POST['nome'] == ''){
            $_SESSION['ERROR'] = 'nome do usuário não foi inserido';
            redirectBack();
        }

        $nome = $_POST['nome'];
        dd($nome);
        $email = $_POST['email'];
        $senha = $_POST['senha'];
        
        
        $user = new User($nome,$email, $senha);

        // $this->repository->addUser($user);

        redirectTo('/usuario');
    }
}