<?php
include "conectar.php";

$codigo = $_POST['codigo'] ?? 0;
$nome = $_POST['nome'] ?? '';
$descricao = $_POST['descricao'] ?? '';
$preco = $_POST['preco'] ?? 0;
$quantidade = $_POST['quantidade'] ?? 0;

if (!is_numeric($codigo) || $codigo <= 0) {
    die("Código inválido");
}

$stmt = $conn->prepare("UPDATE produtos SET nome = ?, descricao = ?, preco = ?, quantidade = ? WHERE codigo = ?");
$stmt->bind_param("ssdii", $nome, $descricao, $preco, $quantidade, $codigo);

if ($stmt->execute()) {
    echo "ok";
} else {
    echo "Erro: " . $stmt->error;
}

$conn->close();
?>