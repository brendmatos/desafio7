<?php require_once 'Pedido.php'; ?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pedido de Compra</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">

        <h2>Cadastro de Pedido</h2>

        <form method="post">

            <label>Produto:</label>
            <input type="text" name="produto" required>

            <label>Quantidade:</label>
            <input type="number" name="quantidade" min="1" required>

            <label>Preço Unitário:</label>
            <input type="number" step="0.01" name="preco" min="0.01" required>

            <label>Tipo de Cliente:</label>
            <select name="cliente" required>
                <option value="normal">Normal</option>
                <option value="premium">Premium</option>
            </select>

            <button type="submit">Calcular Pedido</button>

        </form>

        <?php

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            $pedido = new Pedido(
                $_POST['produto'],
                (int)$_POST['quantidade'],
                (float)$_POST['preco'],
                $_POST['cliente']
            );

            echo "<h3>Resultado:</h3>";
            echo $pedido->exibirDetalhes();
        }

        ?>

    </div>

</body>

</html>