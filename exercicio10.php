<?php
include("auth.php");

$mensagem = "";
$classe = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $dia = (int) $_POST['dia'];
    $mes = (int) $_POST['mes'];

    // Salva cookie com dia e mês
    setcookie("ex10_data", "$dia,$mes", time() + 3600, "/");

    switch ($mes) {
        case 1: $nomeMes = "Janeiro"; break;
        case 2: $nomeMes = "Fevereiro"; break;
        case 3: $nomeMes = "Março"; break;
        case 4: $nomeMes = "Abril"; break;
        case 5: $nomeMes = "Maio"; break;
        case 6: $nomeMes = "Junho"; break;
        case 7: $nomeMes = "Julho"; break;
        case 8: $nomeMes = "Agosto"; break;
        case 9: $nomeMes = "Setembro"; break;
        case 10: $nomeMes = "Outubro"; break;
        case 11: $nomeMes = "Novembro"; break;
        case 12: $nomeMes = "Dezembro"; break;
        default:
            $nomeMes = false;
            break;
    }

    if ($nomeMes) {
        $mensagem = "Data informada: $dia de $nomeMes.";
        $classe = "valido";
    } else {
        $mensagem = "Não existe mês com o número $mes.";
        $classe = "invalido";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Resultado - Exercício 10</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="<?php echo $classe ?>">
    <h2>Bem-vindo, <?php echo $usuario; ?>! <a href="logout.php">Sair</a></h2>
    <h1>Resultado da Validação</h1>

    <?php if (!empty($mensagem)): ?>
        <p><strong><?php echo $mensagem; ?></strong></p>
    <?php endif; ?>

    <?php
    if (isset($_COOKIE['ex10_data'])) {
        echo "<p>Data salva no cookie: <strong>" . htmlspecialchars($_COOKIE['ex10_data']) . "</strong></p>";
    }
    ?>

    <p><a href="exercicio10.html">Tentar novamente</a></p>
    <p><a href="index.index">Voltar ao início</a></p>
</body>
</html>
