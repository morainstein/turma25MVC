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
        $nome = $_POST['nome'];
        $email = $_POST['email'];
        $senha = $_POST['senha'];
        
        $user = new User($nome,$email, $senha);

        $this->repository->addUser($user);

        redirectTo('/usuario');
    }
}