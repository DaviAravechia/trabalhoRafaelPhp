<?php
include("auth.php"); // Verifica se o usuário está logado

$mensagem = "";
$classe = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $a = (float) $_POST['a'];
    $b = (float) $_POST['b'];

    if ($a > $b) {
        $mensagem = "A ($a) é maior que B ($b)";
        $classe = "maior";
    } elseif ($a < $b) {
        $mensagem = "A ($a) é menor que B ($b)";
        $classe = "menor";
    } else {
        $mensagem = "A ($a) é igual a B ($b)";
        $classe = "igual";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Resultado - Exercício 7</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Bem-vindo, <?php echo $usuario; ?>! <a href="logout.php">Sair</a></h2>
    <h1>Resultado da Comparação</h1>

    <?php if (!empty($mensagem)): ?>
        <p class="<?php echo $classe ?>"><?php echo $mensagem; ?></p>
    <?php endif; ?>

    <p><a href="exercicio7.html">Tentar novamente</a></p>
    <p><a href="index.html">Voltar ao início</a></p>
</body>
</html>
