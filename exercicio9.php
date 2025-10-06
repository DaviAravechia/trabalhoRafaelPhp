<?php
include("auth.php");

$mensagem = "";
$classe = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = htmlspecialchars(trim($_POST['nome']));
    $idade = (int) $_POST['idade'];

    // Salva no cookie: ex09_ultimo = "Ana,15"
    setcookie("ex09_ultimo", "$nome,$idade", time() + 3600, "/");

    // Verifica se é maior de idade
    if ($idade >= 18) {
        $mensagem = "$nome é maior de 18 e tem $idade anos.";
    } else {
        $mensagem = "$nome não é maior de 18 e tem $idade anos.";
    }

    // Define a classe CSS por faixa etária
    if ($idade <= 12) {
        $classe = "crianca";
    } elseif ($idade <= 17) {
        $classe = "adolescente";
    } elseif ($idade <= 59) {
        $classe = "adulto";
    } else {
        $classe = "idoso";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Resultado - Exercício 9</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="<?php echo $classe ?>">
    <h2>Bem-vindo, <?php echo $usuario; ?>! <a href="logout.php">Sair</a></h2>
    <h1>Resultado da Verificação</h1>

    <?php if (!empty($mensagem)): ?>
        <p><strong><?php echo $mensagem; ?></strong></p>
    <?php endif; ?>

    <?php
    if (isset($_COOKIE['ex09_ultimo'])) {
        echo "<p>Última verificação salva: <strong>" . htmlspecialchars($_COOKIE['ex09_ultimo']) . "</strong></p>";
    }
    ?>

    <p><a href="exercicio9.html">Verificar outro</a></p>
    <p><a href="index.html">Voltar ao início</a></p>
</body>
</html>
