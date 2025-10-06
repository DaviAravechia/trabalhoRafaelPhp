<?php
include("auth.php"); // Verifica se o usuário está logado

$classe = "";
$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["numero"])) {
    $numero = (int) $_POST["numero"];

    // Salva o número no cookie
    setcookie("ex05_ultimo", $numero, time() + 3600, "/");

    if ($numero % 2 === 0) {
        $mensagem = "$numero é par";
        $classe = "resultado-par";
    } else {
        $mensagem = "$numero é ímpar";
        $classe = "resultado-impar";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Resultado - Exercício 5</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Bem-vindo, <?php echo $usuario; ?>! <a href="logout.php">Sair</a></h2>
    <h1>Resultado - Exercício 5</h1>

    <?php if (!empty($mensagem)): ?>
        <p class="<?php echo $classe ?>"><?php echo $mensagem; ?></p>
    <?php endif; ?>

    <?php
    if (isset($_COOKIE['ex05_ultimo'])) {
        echo "<p>Último número verificado: <strong>" . htmlspecialchars($_COOKIE['ex05_ultimo']) . "</strong></p>";
    }
    ?>

    <p><a href="exercicio5.html">Verificar outro número</a></p>
    <p><a href="index.html">Voltar ao início</a></p>
</body>
</html>
