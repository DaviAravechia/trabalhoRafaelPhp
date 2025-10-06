<?php
include("auth.php"); // Verifica se o usuário está logado

$resultado = "";
$classe = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $num1 = isset($_POST['num1']) ? (float) $_POST['num1'] : null;
    $num2 = isset($_POST['num2']) ? (float) $_POST['num2'] : null;
    $operacao = $_POST['operacao'];

    switch ($operacao) {
        case '+':
            $res = $num1 + $num2;
            $resultado = "$num1 + $num2 = $res";
            break;

        case '-':
            $res = $num1 - $num2;
            $resultado = "$num1 - $num2 = $res";
            break;

        case '*':
            $res = $num1 * $num2;
            $resultado = "$num1 × $num2 = $res";
            break;

        case '/':
            if ($num2 == 0) {
                $resultado = "Erro: divisão por zero!";
                $classe = "erro";
                break;
            }
            $res = $num1 / $num2;
            $resultado = "$num1 ÷ $num2 = $res";
            break;

        case '^':
            $res = pow($num1, $num2);
            $resultado = "$num1 ^ $num2 = $res";
            break;

        case '√':
            if ($num1 < 0) {
                $resultado = "Erro: raiz de número negativo!";
                $classe = "erro";
                break;
            }
            $res = sqrt($num1);
            $resultado = "√$num1 = $res";
            break;

        default:
            $resultado = "Operação inválida.";
            $classe = "erro";
            break;
    }

    if ($classe !== "erro") {
        setcookie("ex04_ultimo", $resultado, time() + 3600, "/");
        $classe = "sucesso";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Resultado - Exercício 4</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="<?php echo $classe ?>">
    <h2>Bem-vindo, <?php echo $usuario; ?>! <a href="logout.php">Sair</a></h2>
    <h1>Resultado - Exercício 4</h1>

    <?php if (!empty($resultado)): ?>
        <p><strong>Resultado:</strong> <?php echo $resultado; ?></p>
    <?php endif; ?>

    <?php
    if (isset($_COOKIE['ex04_ultimo'])) {
        echo "<p>Último cálculo salvo: <strong>" . htmlspecialchars($_COOKIE['ex04_ultimo']) . "</strong></p>";
    }
    ?>

    <p><a href="exercicio4.html">Tentar novamente</a></p>
    <p><a href="index.html">Voltar ao início</a></p>
</body>
</html>
