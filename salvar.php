<?php
include __DIR__ . '/conectar.php';

// Recebe os dados do formulário
$nome = $_POST['nome'] ?? '';
$descricao = $_POST['descricao'] ?? '';
$preco = $_POST['preco'] ?? 0;
$quantidade = $_POST['quantidade'] ?? 0;

// Prepared statement para segurança
$stmt = $conn->prepare("INSERT INTO produtos (nome, descricao, preco, quantidade) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssdi", $nome, $descricao, $preco, $quantidade);

if ($stmt->execute()) {
    // Redireciona de volta para o index
    header("Location: index.php");
    exit;
} else {
    echo "Erro: " . $stmt->error;
}

$conn->close();
?>