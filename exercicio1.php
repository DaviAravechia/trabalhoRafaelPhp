<?php
include("auth.php");

if (isset($_POST['numbereceived'])) {
    $number = $_POST['numbereceived'];
}
if ($number > 0) {
    $mensagem = "<br> Valor positivo";
    $class = "positivo";
} elseif ($number < 0) {
    $mensagem = "<br> Valor negativo";
    $class = "negativo";
} else {
    $mensagem = "<br> Igual a zero";
    $class = "zero";
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Exercício 1</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="<?php echo $class ?>">

<?php
    echo "<p>O número recebido foi: $number</p>";
    echo "<span class='$class'>$mensagem</span>";

?>
<div class="botoes">
        <a class="btn-secundario" href="exercicio1.html"> Tentar novamente</a>
        <a class="btn-secundario" href="index.html"> Voltar ao início</a>
</div>
</body>
</html>