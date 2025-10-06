<?php
include("conexao1.php");
include("auth.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $matricula = trim($_POST['matricula']);
    $nova_carga = (int) $_POST['nova_carga'];

    try {
        // Verifica se aluno existe
        $stmt = $pdo->prepare("SELECT carga_horaria FROM alunos WHERE matricula = ?");
        $stmt->execute([$matricula]);
        $aluno = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$aluno) {
            echo "<p style='background-color:#f8d7da; color:#721c24; padding:10px;'>Matrícula não encontrada.</p>";
            echo '<p><a href="somar_carga.html">Tentar novamente</a></p>';
            exit;
        }

        // Soma carga horária
        $nova_total = $aluno['carga_horaria'] + $nova_carga;

        // Atualiza no banco
        $stmt = $pdo->prepare("UPDATE alunos SET carga_horaria = ? WHERE matricula = ?");
        $stmt->execute([$nova_total, $matricula]);

        echo "<p style='background-color:#d4edda; color:#155724; padding:10px;'>Carga horária atualizada com sucesso! Total agora: $nova_total horas.</p>";
        echo '<p><a href="somarCarga.html">Atualizar outra carga</a></p>';
        echo '<p><a href="index.html">Voltar ao inicio</a></p>';
    } catch (PDOException $e) {
        echo "<p style='background-color:#f8d7da; color:#721c24; padding:10px;'>Erro: " . $e->getMessage() . "</p>";
    }
} else {
    header("Location: somarCarga.html");
    exit;
}
?>
