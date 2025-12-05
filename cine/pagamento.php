<?php include 'db.php'; session_start(); ?>
<?php include 'header.php'; ?>
<link rel="stylesheet" href="style.css">
<div class="container">
<h2>Pagamento</h2>
<?php
if(!$_POST){ die("Acesso inválido"); }

$sessao = $_POST['sessao'];
$assentos = $_POST['assentos'];
$_SESSION['sessao'] = $sessao;
$_SESSION['assentos'] = $assentos;
?>
<p>Total a pagar: R$ <?= count($assentos) * 20 ?>,00</p>
<a href="sucesso.php">Finalizar Compra</a>
</div>
