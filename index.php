<?php include 'conectar.php'; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Controle de Produtos</title>
    <link rel="stylesheet" href="Css/style.css">
</head>
<body>

<h1>Sistema de Controle de Produtos</h1>

<!-- Mensagens -->
<div id="message"></div>

<!-- Formulário -->
<form id="productForm" method="POST" action="salvar.php">
    <input type="hidden" id="codigo" name="codigo">

    <input type="text" id="nome" name="nome" placeholder="Nome do Produto" required>
    <input type="text" id="descricao" name="descricao" placeholder="Descrição" required>

    <input type="number" id="preco" name="preco" placeholder="Preço" step="0.01" min="0">
    <input type="number" id="quantidade" name="quantidade" placeholder="Quantidade" min="0">

    <button type="submit">Salvar</button>
</form>

<!-- Pesquisa -->
<div class="pesquisar">
    <input type="text" id="pesquisar" placeholder="Buscar produto pelo nome">
</div>

<!-- Tabela -->
<table border="1" cellpadding="5" cellspacing="0">
    <thead>
        <tr>
            <th>Código</th>
            <th>Nome</th>
            <th>Descrição</th>
            <th>Preço</th>
            <th>Quantidade</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody id="productList">
        <?php
        // Lista os produtos direto do banco
        $sql = "SELECT * FROM produtos ORDER BY codigo DESC";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row['codigo'] . "</td>";
                echo "<td>" . $row['nome'] . "</td>";
                echo "<td>" . $row['descricao'] . "</td>";
                echo "<td>" . $row['preco'] . "</td>";
                echo "<td>" . $row['quantidade'] . "</td>";
                echo "<td>
                        <button class='edit-btn' data-id='" . $row['codigo'] . "'>Editar</button>
                        <button class='delete-btn' data-id='" . $row['codigo'] . "'>Excluir</button>
                      </td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='6'>Nenhum produto cadastrado.</td></tr>";
        }

        $conn->close();
        ?>
    </tbody>
</table>

<!-- Script JS para interatividade futura -->
<script src="script.js"></script>

</body>
</html>