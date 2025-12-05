<?php
session_start();
require 'db.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$id = $_SESSION['usuario_id'];

$sql = "DELETE FROM usuarios WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->bindParam(':id', $id);

if ($stmt->execute()) {
    session_destroy();
    echo "<p>Sua conta foi deletada com sucesso.</p>";
    echo "<a href='index.php'>Voltar ao início</a>";
} else {
    echo "<p>Erro ao deletar conta.</p>";
}
?>
