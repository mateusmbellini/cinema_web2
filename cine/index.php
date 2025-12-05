<?php include 'header.php'; ?>
<?php include 'db.php'; ?>
<link rel="stylesheet" href="style.css">
<div class="container">
<h2>Filmes em Cartaz</h2>

<div class="filmes-grid">
    <?php
    $filmes = [
        [
            "id" => 1,
            "titulo" => "O Telefone Preto 2",
            "poster" => "poster1.png"
        ],
        [
            "id" => 2,
            "titulo" => "Superbad",
            "poster" => "poster2.png"
        ],
];

    foreach ($filmes as $f):
    ?>
        <div class="card-filme">
            <img src="img/<?= $f['poster'] ?>" class="poster-filme">

            <h3><?= $f['titulo'] ?></h3>

            <a class="btn" href="selecionar_sessao.php?filme=<?= $f['id'] ?>">
                Ver Sessões
            </a>
        </div>
    <?php endforeach; ?>
</div>
</div>

<footer>© Cinemas Mateus & Matheus</footer>
