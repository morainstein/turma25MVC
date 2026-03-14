<?php view('components/header',['tittle'=>'login']); ?>

<form action="/login" method="post">
    <label>Email <input type="email" name="email"></label>
    <label>Senha <input type="password" name="senha"></label>
    <input type="submit">
</form>

<?php view('components/footer'); ?>