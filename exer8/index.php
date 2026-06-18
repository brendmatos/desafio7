<?php require_once 'CalculadoraFinanceira.php'; ?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora Financeira</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">

        <h2>Calculadora Financeira</h2>

        <form method="post">

            <label>Valor da Compra (R$):</label>
            <input type="number" step="0.01" name="valor" min="0.01" required>

            <label>Número de Parcelas:</label>
            <input type="number" name="parcelas" min="1" required>

            <label>Taxa de Juros Mensal (%):</label>
            <input type="number" step="0.01" name="juros" min="0" required>

            <button type="submit">Calcular</button>

        </form>

        <?php

        if ($_SERVER["REQUEST_METHOD"] == "POST") {

            $calc = new CalculadoraFinanceira(
                (float)$_POST["valor"],
                (int)$_POST["parcelas"],
                (float)$_POST["juros"]
            );

            echo "<h3>Resultado:</h3>";
            echo $calc->exibirDetalhes();
        }

        ?>

    </div>

</body>

</html>