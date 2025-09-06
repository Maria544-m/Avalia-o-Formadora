<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Resultado</title>
    <link rel="stylesheet" href="estilo.css">
</head>

<body>
    <div class="form-container">
        <h2>Resultado do Aluno</h2>

        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $nome = $_POST["nome"];
            $matricula = $_POST["matricula"];
            $nota1 = floatval($_POST["nota1"]);
            $nota2 = floatval($_POST["nota2"]);
            $media = ($nota1 + $nota2) / 2;

            // Define o status do aluno
            if ($media >= 7) {
                $status = "Aprovado";
            } elseif ($media >= 4) {
                $status = "Prova Final";
            } else {
                $status = "Reprovado";
            }

            // Define a classe de estilo para o status
            $class = '';
            if ($status === "Aprovado") {
                $class = 'status-aprovado';
            } elseif ($status === "Prova Final") {
                $class = 'status-final';
            } else {
                $class = 'status-reprovado';
            }
        ?>
            <p><strong>Nome do Aluno:</strong> <?= htmlspecialchars($nome) ?></p>
            <p><strong>Matrícula:</strong> <?= htmlspecialchars($matricula) ?></p>
            <p><strong>Nota 1:</strong> <?= number_format($nota1, 1) ?></p>
            <p><strong>Nota 2:</strong> <?= number_format($nota2, 1) ?></p>
            <p><strong>Média:</strong> <?= number_format($media, 1) ?></p>
            <p><strong>Status:</strong> <span class="<?= $class ?>"><?= $status ?></span></p>
        <?php
        } else {
            echo "<p>Erro: Acesso inválido.</p>";
        }
        ?>

    </div>
</body>

</html>