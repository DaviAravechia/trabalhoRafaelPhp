<?php
include("conexao.php");

$nome = $_POST['nome'];
$senha = $_POST['senha'];

$sql = "SELECT * FROM usuarios WHERE nome='$nome'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $usuarios = $result->fetch_assoc();

    if (password_verify($senha, $usuarios['senha'])) {
        // Cria cookie válido por 1 hora
        setcookie("usuario_logado", $usuarios['nome'], time() + 3600, "/");
        
        
        sleep(3);

        // Redireciona para index.html
        header("Location: index.html");
        exit(); // Importante para parar a execução após redirecionar
    } else {
        echo "<p>Senha incorreta.</p>";
    }
} else {
    echo "<p>Nome não encontrado.</p>";
    echo "<p><a href='login.html'>Tentar novamente</a></p>";
}
        


$conn->close();
?>
