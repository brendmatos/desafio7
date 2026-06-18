<?php require_once 'ConversorMoeda.php'; ?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conversor de Moedas</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">

        <h2>Conversor de Moedas</h2>

        <form method="post">

            <label>Valor em Reais (R$):</label>
            <input type="number" step="0.01" name="valor" min="0.01" required>

            <label>Moeda de Destino:</label>
            <select name="moeda" required>
                <option value="USD">Dólar (USD)</option>
                <option value="EUR">Euro (EUR)</option>
            </select>

            <label>Cotação Atual:</label>
            <input type="number" step="0.01" name="cotacao" min="0.01" required>

            <button type="submit">Converter</button>

        </form>

        <?php

        if ($_SERVER["REQUEST_METHOD"] == "POST") {

            $conversor = new ConversorMoeda(
                (float)$_POST["valor"],
                $_POST["moeda"],
                (float)$_POST["cotacao"]
            );

            echo "<h3>Resultado:</h3>";
            echo $conversor->exibirDetalhes();
        }

        ?>

    </div>

</body>

</html>