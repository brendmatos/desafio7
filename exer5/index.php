<?php
require_once 'Produto.php';
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Controle de Estoque</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">

        <h2>Controle de Estoque</h2>

        <form method="post">

            <label>Nome do Produto:</label>
            <input type="text" name="nome" required>

            <label>Quantidade Inicial:</label>
            <input type="number" name="estoque" min="0" required>

            <label>Valor Unitário:</label>
            <input type="number" step="0.01" name="valor" min="0.01" required>

            <label>Tipo de Movimentação:</label>
            <select name="operacao">
                <option value="entrada">Entrada</option>
                <option value="saida">Saída</option>
            </select>

            <label>Quantidade da Movimentação:</label>
            <input type="number" name="quantidade" min="0" required>

            <button type="submit">Processar</button>

        </form>

        <?php

        if ($_SERVER["REQUEST_METHOD"] == "POST") {

            $produto = new Produto(
                $_POST["nome"],
                (int)$_POST["estoque"],
                (float)$_POST["valor"]
            );

            $quantidade = (int)$_POST["quantidade"];

            if ($_POST["operacao"] == "entrada") {
                $produto->entradaEstoque($quantidade);
            } else {
                $produto->saidaEstoque($quantidade);
            }

            echo "<h3>Resultado:</h3>";
            echo $produto->exibirDetalhes();
        }

        ?>

    </div>

</body>

</html>