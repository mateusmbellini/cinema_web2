<?php 
include 'db.php'; 
?>
<?php include 'header.php'; ?>
<link rel="stylesheet" href="style.css">

<div class="container">
<h2>Selecione seus Assentos</h2>

<?php
if (!isset($_GET['sessao'])) {
    die("Sessão não informada.");
}

$sessao = $_GET['sessao'];

$assentos = $pdo->prepare("SELECT * FROM assentos WHERE sessao_id = ?");
$assentos->execute([$sessao]);
$lista = $assentos->fetchAll();
?>

<form method="post" action="pagamento.php">
<input type="hidden" name="sessao" value="<?= $sessao ?>">

<div class="grid-assentos">
<?php foreach($lista as $a): ?>
    <label class="label-assento">
        <input type="checkbox" 
               name="assentos[]" 
               value="<?= $a['id'] ?>" 
               <?= $a['ocupado'] ? 'disabled' : '' ?>>

        <div class="assento <?= $a['ocupado'] ? 'ocupado' : 'livre' ?>">
            <?= $a['assento'] ?>
        </div>
    </label>
<?php endforeach; ?>
</div>

<br><br>
<button>Continuar</button>
</form>
</div>
