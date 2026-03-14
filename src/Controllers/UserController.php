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

    public function formLogin()
    {
        view('formLogin');
    }

    public function loginInFact()
    {
        $email = $_POST['email'];
        $senha = $_POST['senha'];

        $user = $this->repository->findUserByEmail($email);
        
        $login = password_verify($senha,$user->senha);

        if($login){
            $_SESSION['id'] = $user->id;
            $_SESSION['nome'] = $user->nome;
            $_SESSION['email'] = $user->email;
            redirectTo('/');
        }else{
            addFlashMsg('Login inválido');
        }

    }

    public function logout()
    {
        session_destroy();
        redirectTo('/login');
    }

    public function boasVindas()
    {
        view('components/header',['tittle'=>'Bem vindo']);
        echo "<h1>Seja bem vindo ao meu site</h1><br>";
        echo "<p>clique <a href='/usuario/create'>aqui</a> para cadastrar um usuário</p><br>";
        echo "<p>Para visualizar os usuários cadastrados, clique <a href='/usuario'>aqui</a></p>";
        view('components/footer');
    }

    public function index()
    {
        $users = $this->repository->all();
        $noticias = [
            [
                "img" => "https://s2-g1.glbimg.com/deD8XYud9dskJpXZ9w4u72Xd3ZQ=/0x0:1920x1080/540x304/smart/filters:max_age(3600)/http://s.glbimg.com/jo/g1/f/original/2014/12/18/exterminador_do_futuro.jpg",
                "topic" => "Máquinas no poder",
                "tittle" => "China alerta EUA",
            ],
            [
                "img" => "https://s2-g1.glbimg.com/eUlGLC16ZZK2NHy1JzNpGZZp2iM=/0x158:4000x2408/540x304/smart/filters:max_age(3600)/https://i.s3.glbimg.com/v1/AUTH_59edd422c0c84a879bd37670ae4f538a/internal_photos/bs/2026/w/n/7m5KpAQuuON1F8KnwU2A/credito-victor-juca-09-oas300624-dsc-0014-1-.jpg",
                "topic" => "cinema",
                "tittle" => "Agente secreto",
            ],
            [
                "img" => 'https://s2-g1.glbimg.com/H2xbomKWOLOS1u1WBaOWiPphEXk=/0x0:8256x4644/540x304/smart/filters:max_age(3600)/https://i.s3.glbimg.com/v1/AUTH_59edd422c0c84a879bd37670ae4f538a/internal_photos/bs/2025/R/v/ezHm5zSIuTpPTlr0YTIw/bolsonaro.jpg',
                "topic" => 'Papuda',
                "tittle" => 'pega a cloroquina pq o pai n ta ok',
            ]
        ];
        
        view('home',['users' => $users, 'noticias' => $noticias]);
    }

    public function create()
    {
        view('formCreateUser');
    }

    public function store()
    {        
        $nome = $_POST['nome'];
        $email = $_POST['email'];
        $senha = password_hash($_POST['senha'],PASSWORD_ARGON2I);

        dd($_POST);

        $user = new User($nome,$email, $senha);


        // $this->repository->addUser($user);

        redirectTo('/usuario');
    }
}