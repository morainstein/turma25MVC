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

    <?php view('components/card',[
        "img" => "https://s2-g1.glbimg.com/deD8XYud9dskJpXZ9w4u72Xd3ZQ=/0x0:1920x1080/540x304/smart/filters:max_age(3600)/http://s.glbimg.com/jo/g1/f/original/2014/12/18/exterminador_do_futuro.jpg",
        "topic" => "Máquinas no poder",
        "tittle" => "China alerta EUA",
    ]); ?>

    <?php view('components/card',[
        "img" => "https://s2-g1.glbimg.com/eUlGLC16ZZK2NHy1JzNpGZZp2iM=/0x158:4000x2408/540x304/smart/filters:max_age(3600)/https://i.s3.glbimg.com/v1/AUTH_59edd422c0c84a879bd37670ae4f538a/internal_photos/bs/2026/w/n/7m5KpAQuuON1F8KnwU2A/credito-victor-juca-09-oas300624-dsc-0014-1-.jpg",
        "topic" => "cinema",
        "tittle" => "Agente secreto",
    ]); ?>


<?php view('components/footer'); ?>
