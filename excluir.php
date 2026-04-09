<?php
include "conectar.php";

$codigo = $_POST['codigo'] ?? 0;

if (!is_numeric($codigo) || $codigo <= 0) {
    die("Código inválido");
}

$stmt = $conn->prepare("DELETE FROM produtos WHERE codigo = ?");
$stmt->bind_param("i", $codigo);

if ($stmt->execute()) {
    echo "ok";
} else {
    echo "Erro: " . $stmt->error;
}

$conn->close();
?>