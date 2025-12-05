<?php include 'db.php'; session_start(); ?>
<?php include 'header.php'; ?>
<link rel="stylesheet" href="style.css">
<div class="container">
<h2>Compra Confirmada!</h2>
<?php
$sessao = $_SESSION['sessao'];
$assentos = $_SESSION['assentos'];

foreach($assentos as $id){
    $pdo->prepare("UPDATE assentos SET ocupado=1 WHERE id=?")->execute([$id]);
}

echo "Assentos reservados com sucesso!";
?>
<br><br>
<a href="index.php">Voltar ao início</a>
</div>
