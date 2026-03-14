<?php view('components/header',["tittle"=>"Lista usuários"]); ?>

<h1>Listagem de usuários</h1>
    <table>
        <thead>
            <th>Nome</th>
            <th>Email</th>
            <th>Editar</th>
            <th>Excluir</th>
        </thead>
        <?php foreach($users as $user): ?>
            <tr>
                <td><?= $user->nome ?></td>
                <td><?= $user->email ?></td>
                <td>
                    <a href="/usuario/edit?id=<?= $user->id ?>">
                        <img src="../assets/edit.png" alt="">
                    </a>
                </td>
                <td>
                    <a href="/usuario/delete?id=<?= $user->id ?>">
                        <img src="../assets/delete.png" alt="">
                    </a>
                </td>
            </tr>
        <?php endforeach ?>
    </table>

    <?php foreach($noticias as $noticia){
        view('components/card',$noticia);
    } ?>
    
<?php view('components/footer'); ?>
