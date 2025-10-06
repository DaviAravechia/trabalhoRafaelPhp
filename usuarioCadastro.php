<?php
include("conexao.php");
include("auth.php");


$nome = $_POST['nome'];
$email = $_POST['email'];
$senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);

$sql = "INSERT INTO usuarios (nome, email, senha) VALUES ('$nome', '$email', '$senha')";

if ($conn->query($sql) === TRUE) {
  echo "<h3>Usuário cadastrado com sucesso!</h3>";
  echo '<a href="login.html">Ir para Login</a>';
} else {
  echo "Erro ao cadastrar: " . $conn->error;
}

$conn->close();
?>
