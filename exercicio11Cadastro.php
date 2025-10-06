<?php
include("conexaoAluno.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Recebe e limpa os dados do formulário
    $nome = trim($_POST['nome']);
    $matricula = trim($_POST['matricula']);
    $curso = trim($_POST['curso']);
    $email = trim($_POST['email']);
    $telefone = trim($_POST['telefone']);
    $endereco = trim($_POST['endereco']);
    $cep = trim($_POST['cep']);
    $cidade = trim($_POST['cidade']);
    $uf = trim($_POST['uf']);
    $curso_horas = trim($_POST['curso_horas']);
    $carga_horaria = (int) $_POST['carga_horaria'];

    try {
        // Prepara o SQL para inserir dados
        $stmt = $pdo->prepare("INSERT INTO alunos 
            (nome, matricula, curso, email, telefone, endereco, cep, cidade, uf, curso_horas, carga_horaria) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        
        $stmt->execute([
            $nome, $matricula, $curso, $email, $telefone, 
            $endereco, $cep, $cidade, $uf, $curso_horas, $carga_horaria
        ]);

        echo "<p style='background-color:#d4edda; color:#155724; padding:10px;'>Aluno cadastrado com sucesso!</p>";
        echo '<p><a href="exercicio11Cadastro.html">Cadastrar outro aluno</a></p>';
        echo '<p><a href="index.html">Voltar ao inicio</a></p>';
    } catch (PDOException $e) {
        // Caso matrícula duplicada ou erro
        if ($e->getCode() == 23000) { // violação de chave única
            echo "<p style='background-color:#f8d7da; color:#721c24; padding:10px;'>Erro: Matrícula já cadastrada!</p>";
        } else {
            echo "<p style='background-color:#f8d7da; color:#721c24; padding:10px;'>Erro ao cadastrar: " . $e->getMessage() . "</p>";
        }
        echo '<p><a href="exercicio11Cadastro.html">Voltar ao formulário</a></p>';
    }
} else {
    // Se acesso direto sem POST, redireciona
    header("Location: exercicio11Cadastro.html");
    exit;
}
?>
