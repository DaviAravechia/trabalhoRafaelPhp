<?php
include("auth.php"); // Verifica login

// Inicialização
$mensagem = "";
$classe = "";
$resultado = "";
$numero = null;

// Função recursiva para calcular o fatorial
function fatorial($n) {
    if ($n <= 1) return 1;
    return $n * fatorial($n - 1);
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["numero"])) {
    $numero = (int) $_POST["numero"];

    if ($numero < 0 || $numero > 20) {
        $mensagem = "Erro: número deve estar entre 0 e 20.";
        $classe = "erro";
    } else {
        // Salva o número no cookie
        setcookie("ex03_ultimo", $numero, time() + 3600, "/");

        // Monta a string do cálculo: 5 × 4 × 3 × 2 × 1
        $calculo = implode(" × ", range($numero, 1));
        $fatorial = fatorial($numero);
        $mensagem = "$numero! = $calculo = $fatorial";
        $classe = "sucesso";
    }
}        
?>
    
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=<body class="<?php echo $classe ?>">
    <h2>Bem-vindo, <?php echo $usuario; ?>! <a href="logout.php">Sair</a></h2>
    <h1>Exercício 3 - Cálculo do Fatorial (Recursivo)</h1>
    <title>Document</title>
</head>
<body>
    <?php if (!empty($mensagem)): 
        echo "<h3>Resultado:</h3>";
        echo "<p>$mensagem</p>";
    endif; 
    
    if (isset($_COOKIE['ex03_ultimo'])) {
        echo "<p>Último número utilizado: " . htmlspecialchars($_COOKIE['ex03_ultimo']) . "</p>";
    }
    ?>
    <div class="botoes">
        <a class="btn-secundario" href="exercicio3.html"> Tentar novamente</a>
        <a class="btn-secundario" href="index.html"> Voltar ao início</a>
    </div>
</body>
</html>