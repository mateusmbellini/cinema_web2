<?php include 'db.php'; session_start(); ?>
<?php include 'header.php'; ?>
<link rel="stylesheet" href="style.css">

<div class="container">
<h2>Criar Conta</h2>

<?php
if($_POST){

    $stmt = $pdo->prepare("INSERT INTO usuarios(nome,email,senha) VALUES(?,?,?)");
    $stmt->execute([
        $_POST['nome'],
        $_POST['email'],
        password_hash($_POST['senha'], PASSWORD_DEFAULT)
    ]);

    $novoID = $pdo->lastInsertId();

    $_SESSION['usuario_id'] = $novoID;
    $_SESSION['usuario_nome'] = $_POST['nome'];

    header("Location: index.php");
    exit;
}
?>

<form method="post">
    Nome: <input name="nome" required><br>
    Email: <input name="email" required><br>
    Senha: <input type="password" name="senha" required><br>
    <button>Cadastrar</button>
</form>
</div>
