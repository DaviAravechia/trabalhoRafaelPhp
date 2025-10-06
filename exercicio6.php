<?php
include("auth.php"); // Verifica se o usuário está logado

$mensagem = "";
$classe = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Pega e converte para números
    $valores = [
        (float)$_POST['a'],
        (float)$_POST['b'],
        (float)$_POST['c'],
        (float)$_POST['d'],
        (float)$_POST['e']
    ];

    // Ordena os valores em ordem crescente
    sort($valores);

    $menor = $valores[0];
    $meio  = $valores[2]; // valor do meio
    $maior = $valores[4];

    // Salva no cookie conforme enunciado
    $cookie_valor = "maior:$maior,medio:$meio,menor:$menor";
    setcookie("ex07_resultado", $cookie_valor, time() + 3600, "/");

    $mensagem = $valores;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Resultado - Exercício 6</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Bem-vindo, <?php echo $usuario; ?>! <a href="logout.php">Sair</a></h2>
    <h1>Resultado - Valores em Ordem Crescente</h1>

    <?php if (!empty($mensagem)): ?>
        <p>
            <?php
            echo "<span class='menor'>Menor: {$mensagem[0]}</span><br>";
            echo "<span class='medio'>Médio: {$mensagem[2]}</span><br>";
            echo "<span class='maior'>Maior: {$mensagem[4]}</span><br>";
            echo "<br><strong>Ordem completa:</strong> " . implode(", ", $mensagem);
            ?>
        </p>
    <?php endif; ?>

    <?php
    if (isset($_COOKIE['ex07_resultado'])) {
        echo "<p>Último resultado salvo: <strong>" . htmlspecialchars($_COOKIE['ex07_resultado']) . "</strong></p>";
    }
    ?>

    <p><a href="exercicio6.html">Tentar novamente</a></p>
    <p><a href="index.html">Voltar ao início</a></p>
</body>
</html>
