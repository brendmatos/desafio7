<?php require_once 'Viagem.php'; ?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Planejamento de Viagem</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">

        <h2>Planejamento de Viagem</h2>

        <form method="post">

            <label>Origem:</label>
            <input type="text" name="origem" required>

            <label>Destino:</label>
            <input type="text" name="destino" required>

            <label>Distância (km):</label>
            <input type="number" step="0.01" name="distancia" required>

            <label>Tempo Estimado (horas):</label>
            <input type="number" step="0.01" name="tempo" required>

            <label>Tipo de Combustível:</label>
            <select name="combustivel" required>
                <option value="gasolina">Gasolina</option>
                <option value="etanol">Etanol</option>
            </select>

            <label>Consumo do Veículo (km/l):</label>
            <input type="number" step="0.01" name="consumo" required>

            <button type="submit">Calcular Viagem</button>

        </form>

        <?php

        if ($_SERVER["REQUEST_METHOD"] == "POST") {

            $viagem = new Viagem(
                $_POST["origem"],
                $_POST["destino"],
                (float)$_POST["distancia"],
                (float)$_POST["tempo"],
                $_POST["combustivel"],
                (float)$_POST["consumo"]
            );

            echo "<h3>Resultado:</h3>";
            echo $viagem->exibirDetalhes();
        }

        ?>

    </div>

</body>

</html>