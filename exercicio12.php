<?php
include("conexaoAluno.php");


$nome = $_POST['nome'] ?? '';
$matricula = $_POST['matricula'] ?? '';
$email = $_POST['email'] ?? '';

// Construir query dinâmica
$query = "SELECT * FROM alunos WHERE 1=1 ";
$params = [];

if (!empty($nome)) {
    $query .= " AND nome LIKE ? ";
    $params[] = "%$nome%";
}
if (!empty($matricula)) {
    $query .= " AND matricula LIKE ? ";
    $params[] = "%$matricula%";
}
if (!empty($email)) {
    $query .= " AND email LIKE ? ";
    $params[] = "%$email%";
}

try {
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $alunos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "<h1>Resultados da Busca</h1>";
    echo "<p><a href='exercicio12.html'>Nova Busca</a></p>";
    echo "<p><a href='index.html'>Voltar ao inicio</a></p>";

    if (count($alunos) === 0) {
        echo "<p>Nenhum aluno encontrado.</p>";
    } else {
        echo "<table border='1' cellpadding='5' cellspacing='0'>";
        echo "<tr>
            <th>Nome</th><th>Matrícula</th><th>Curso</th><th>E-mail</th><th>Telefone</th>
            <th>Endereço</th><th>CEP</th><th>Cidade</th><th>UF</th><th>Curso Horas</th><th>Carga Horária</th>
        </tr>";

        foreach ($alunos as $aluno) {
            echo "<tr>
                <td>" . htmlspecialchars($aluno['nome']) . "</td>
                <td>" . htmlspecialchars($aluno['matricula']) . "</td>
                <td>" . htmlspecialchars($aluno['curso']) . "</td>
                <td>" . htmlspecialchars($aluno['email']) . "</td>
                <td>" . htmlspecialchars($aluno['telefone']) . "</td>
                <td>" . htmlspecialchars($aluno['endereco']) . "</td>
                <td>" . htmlspecialchars($aluno['cep']) . "</td>
                <td>" . htmlspecialchars($aluno['cidade']) . "</td>
                <td>" . htmlspecialchars($aluno['uf']) . "</td>
                <td>" . htmlspecialchars($aluno['curso_horas']) . "</td>
                <td>" . htmlspecialchars($aluno['carga_horaria']) . "</td>
            </tr>";
        }

        echo "</table>";
    }
} catch (PDOException $e) {
    echo "Erro ao buscar alunos: " . $e->getMessage();
}
?>
