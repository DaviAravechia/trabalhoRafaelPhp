<?php
include("conexaoAluno.php");

$nome = $_POST['nome'] ?? '';
$matricula = $_POST['matricula'] ?? '';
$email = $_POST['email'] ?? '';

if (empty($nome) && empty($matricula) && empty($email)) {
    echo "<p style='background-color:#f8d7da; color:#721c24; padding:10px;'>Informe ao menos um critério para exclusão.</p>";
    echo '<p><a href="excluirAlunos.html">Voltar</a></p>';
    echo '<p><a href="index.html">Voltar ao inicio</a></p>';
    exit;
}

// Construir query para DELETE
$query = "DELETE FROM alunos WHERE 1=1 ";
$params = [];

if (!empty($nome)) {
    $query .= " AND nome = ? ";
    $params[] = $nome;
}
if (!empty($matricula)) {
    $query .= " AND matricula = ? ";
    $params[] = $matricula;
}
if (!empty($email)) {
    $query .= " AND email = ? ";
    $params[] = $email;
}

try {
    // Para garantir que existe o registro antes de deletar:
    $checkQuery = "SELECT COUNT(*) FROM alunos WHERE 1=1 ";
    $checkParams = [];
    if (!empty($nome)) {
        $checkQuery .= " AND nome = ? ";
        $checkParams[] = $nome;
    }
    if (!empty($matricula)) {
        $checkQuery .= " AND matricula = ? ";
        $checkParams[] = $matricula;
    }
    if (!empty($email)) {
        $checkQuery .= " AND email = ? ";
        $checkParams[] = $email;
    }
    $stmtCheck = $pdo->prepare($checkQuery);
    $stmtCheck->execute($checkParams);
    $count = $stmtCheck->fetchColumn();

    if ($count == 0) {
        echo "<p style='background-color:#f8d7da; color:#721c24; padding:10px;'>Nenhum registro encontrado para exclusão.</p>";
        echo '<p><a href="excluirAlunos.html">Voltar</a></p>';
        exit;
    }

    // Executa exclusão
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);

    echo "<p style='background-color:#d4edda; color:#155724; padding:10px;'>Registro(s) excluído(s) com sucesso!</p>";
    echo '<p><a href="excluirAlunos.html">Excluir outro aluno</a></p>';
} catch (PDOException $e) {
    echo "<p style='background-color:#f8d7da; color:#721c24; padding:10px;'>Erro na exclusão: " . $e->getMessage() . "</p>";
}
?>
