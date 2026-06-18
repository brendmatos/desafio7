<?php require_once 'Aluno.php'; ?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Aluno</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">

        <h2>Informações do Aluno</h2>

        <form method="post">

            <label>
                Nome:
                <input type="text" name="nome" required>
            </label>

            <label>
                Disciplina:
                <input type="text" name="disciplina" required>
            </label>

            <label>
                Nota 1:
                <input type="number" step="0.01" min="0" max="10" name="nota1" required>
            </label>

            <label>
                Nota 2:
                <input type="number" step="0.01" min="0" max="10" name="nota2" required>
            </label>

            <label>
                Nota 3:
                <input type="number" step="0.01" min="0" max="10" name="nota3" required>
            </label>

            <button type="submit">Calcular Média</button>

        </form>

        <?php

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            $nota1 = (float) $_POST['nota1'];
            $nota2 = (float) $_POST['nota2'];
            $nota3 = (float) $_POST['nota3'];

            if (
                $nota1 < 0 || $nota1 > 10 ||
                $nota2 < 0 || $nota2 > 10 ||
                $nota3 < 0 || $nota3 > 10
            ) {

                echo "<h3>Erro: As notas devem estar entre 0 e 10.</h3>";

            } else {

                $aluno = new Aluno(
                    $_POST['nome'],
                    $_POST['disciplina'],
                    $nota1,
                    $nota2,
                    $nota3
                );

                echo "<h3>Resultado:</h3>";
                echo $aluno->exibirDetalhes();
            }
        }

        ?>

    </div>

</body>

</html>