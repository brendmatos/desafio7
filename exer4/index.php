<?php require_once 'Carro.php'; ?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Análise do Veículo</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">

        <h2>Dados do Veículo</h2>

        <form method="post">

            <label>Modelo:</label>
            <input type="text" name="modelo" required>

            <label>Combustível:</label>
            <select name="combustivel" required>
                <option value="gasolina">Gasolina</option>
                <option value="etanol">Etanol</option>
            </select>

            <label>Capacidade do Tanque (Litros):</label>
            <input type="number" step="0.1" name="tanque" required>

            <label>Consumo (Km/L):</label>
            <input type="number" step="0.1" name="consumo" required>

            <label>Km Rodados:</label>
            <input type="number" name="km" required>

            <button type="submit">Calcular</button>

        </form>

        <?php

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            $carro = new Carro(
                $_POST['modelo'],
                $_POST['combustivel'],
                (float)$_POST['tanque'],
                (float)$_POST['consumo'],
                (int)$_POST['km']
            );

            echo "<h3>Resultado:</h3>";
            echo $carro->exibirDetalhes();
        }

        ?>

    </div>

</body>

</html>