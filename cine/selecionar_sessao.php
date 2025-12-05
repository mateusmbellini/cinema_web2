<?php include 'db.php'; ?>
<?php include 'header.php'; ?>
<link rel="stylesheet" href="style.css">
<div class="container">
<h2>Escolha uma Sessão</h2>
<?php
$id = $_GET['filme'];
$stmt = $pdo->prepare("SELECT * FROM sessoes WHERE filme_id=?");
$stmt->execute([$id]);
$sessoes = $stmt->fetchAll();

foreach($sessoes as $s): ?>
    <div class="card">
        <p>Horário: <?= $s['horario'] ?> | Linguagem: <?= $s['linguagem'] ?></p>
        <a href="selecionar_assento.php?sessao=<?= $s['id'] ?>">Escolher Assentos</a>
    </div>
<?php endforeach; ?>
</div>