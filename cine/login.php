<?php include 'db.php'; session_start(); ?>
<?php include 'header.php'; ?>
<link rel="stylesheet" href="style.css">

<div class="container">
<h2>Login</h2>

<?php
if($_POST){
    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email=?");
    $stmt->execute([$_POST['email']]);
    $u = $stmt->fetch();

    if($u && password_verify($_POST['senha'], $u['senha'])){

        $_SESSION['usuario_id'] = $u['id'];
        $_SESSION['usuario_nome'] = $u['nome'];

        header("Location: index.php");
        exit;
    }

    echo "Login inválido";
}
?>

<form method="post">
Email: <input name="email"><br>
Senha: <input type="password" name="senha"><br>
<button>Entrar</button>
</form>
</div>