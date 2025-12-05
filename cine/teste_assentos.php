<?php
require 'includes/conexao.php';

$sql = "SELECT * FROM assentos";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<h2>Assentos encontrados no banco:</h2>";
    while($row = $result->fetch_assoc()) {
        echo "Assento: " . $row['assento'] . " | Ocupado: " . $row['ocupado'] . "<br>";
    }
} else {
    echo "Nenhum assento foi encontrado no banco!";
}
?>