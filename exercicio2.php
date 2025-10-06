<?php
include("auth.php");

$resultado = "";
if (isset($_POST['tabuada'])){
    $tabuada = $_POST['tabuada'];
    echo "A tabuada do número " . $tabuada . " é: <br>";
    $resultado .= "<ul class='tabuada'>";
}
 for ($i = 0; $i <= 10; $i++) {
            $resultado .= "<li> $tabuada × $i = " . ($tabuada * $i) . "</li>";
}
        $resultado .= "</ul>"
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Resultado - Exercício 2</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="login-container">
        <h2>Resultado - Exercício 2</h2>

        <?php
            if (!empty($resultado)) {
                echo $resultado;
            }
        ?>

        <div class="botoes">
            <a class="btn-secundario" href="exercicio2.html"> Tentar novamente</a>
            <a class="btn-secundario" href="index.html"> Voltar ao início</a>
        </div>
    </div>
</body>
</html>      

