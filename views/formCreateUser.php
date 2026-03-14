<?php view('components/header',['tittle' => 'Criar usuário']); ?>


<body>

<form action="/usuario" method="post">

    <label>Nome: <input type="text" name="nome"></label>
    <label>Email: <input type="email" name="email"></label>
    <label>Senha: <input type="password" name="senha"></label>
    <input type="submit" value="Cadastrar">

</form>
    
<?php view('components/footer'); ?>
