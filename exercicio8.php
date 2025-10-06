<?php
include("auth.php");

$situacao = "";
$classe = "";
$mensagem = "";
$novaMedia = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $notas = [
        (float) $_POST['nota1'],
        (float) $_POST['nota2'],
        (float) $_POST['nota3']
    ];

    // Média SGA: ((A1*2)+(A2*2)+(A3*1)) / 5
    $media = (($notas[0] * 2) + ($notas[1] * 2) + ($notas[2] * 1)) / 5;

    // Armazena cookie
    setcookie("ex08_media", round($media, 2), time() + 3600, "/");

    if ($media >= 7) {
        $situacao = "Aprovado";
        $classe = "aprovado";
        $mensagem = "Média: " . number_format($media, 2) . " - Aprovado";
    } elseif ($media >= 5) {
        $situacao = "Recuperação";
        $classe = "recuperacao";

        // Se REC foi enviado, calcula nova média
        if (isset($_POST['recuperacao'])) {
            $rec = (float) $_POST['recuperacao'];
            $novaMedia = ($media + $rec) / 2;

            if ($novaMedia >= 7) {
                $mensagem = "Média com recuperação: " . number_format($novaMedia, 2) . " - Aprovado após recuperação";
                $classe = "aprovado";
            } else {
                $mensagem = "Média com recuperação: " . number_format($novaMedia, 2) . " - Reprovado após recuperação";
                $classe = "reprovado";
            }
        } else {
            // Exibir formulário de recuperação
            $mensagem = "Média: " . number_format($media, 2) . " - Em recuperação. Informe a nota da recuperação abaixo.";
            $mostrarRecuperacao = true;
        }

    } else {
        $situacao = "Reprovado";
        $classe = "reprovado";
        $mensagem = "Média: " . number_format($media, 2) . " - Reprovado";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Resultado - Exercício 8</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="<?php echo $classe ?>">
    <h2>Bem-vindo, <?php echo $usuario; ?>! <a href="logout.php">Sair</a></h2>
    <h1>Resultado da Média</h1>

    <?php if (!empty($mensagem)): ?>
        <p><strong><?php echo $mensagem; ?></strong></p>
    <?php endif; ?>

    <?php if (!empty($mostrarRecuperacao)): ?>
        <form method="post" action="exercicio8.php">
            <!-- Reenvia as notas originais -->
            <input type="hidden" name="nota1" value="<?php echo $notas[0]; ?>">
            <input type="hidden" name="nota2" value="<?php echo $notas[1]; ?>">
            <input type="hidden" name="nota3" value="<?php echo $notas[2]; ?>">

            <label>Nota da Recuperação:
                <input type="number" step="0.1" name="recuperacao" required>
            </label>
            <button type="submit">Calcular nova média</button>
        </form>
    <?php endif; ?>

    <?php
    if (isset($_COOKIE['ex08_media'])) {
        echo "<p>Média salva no cookie: <strong>" . htmlspecialchars($_COOKIE['ex08_media']) . "</strong></p>";
    }
    ?>

    <p><a href="exercicio8.html">Calcular novamente</a></p>
    <p><a href="index.html">Voltar ao início</a></p>
</body>
</html>
