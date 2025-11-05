<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Paciente</title>

    <!-- Conexão com o CSS -->
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php
include "conexao.php";

// Busca pacientes e médicos para os selects
$pacientes = $pdo->query("SELECT * FROM tb_paciente ORDER BY nome")->fetchAll(PDO::FETCH_ASSOC);
$medicos = $pdo->query("SELECT * FROM tb_medico ORDER BY nome")->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_paciente = $_POST['id_paciente'];
    $id_medico = $_POST['id_medico'];
    $data = $_POST['data_consulta'];
    $hora = $_POST['hora_consulta'];

    // Verifica se já existe uma consulta neste dia e hora
    $sql = "SELECT COUNT(*) FROM tb_consulta WHERE data_consulta = ? AND hora_consulta = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$data, $hora]);
    $existe = $stmt->fetchColumn();

    if ($existe > 0) {
        echo "<p style='color:red'>⚠️ Já existe uma consulta marcada neste dia e horário!</p>";
    } else {
        $sql = "INSERT INTO tb_consulta (id_paciente, id_medico, data_consulta, hora_consulta)
                VALUES (?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id_paciente, $id_medico, $data, $hora]);

        echo "<p style='color:green'>✅ Consulta agendada com sucesso!</p>";
    }
}
?>

<h2>Agendar Consulta</h2>
<form method="post">
    Paciente:
    <select name="id_paciente" required>
        <option value="">Selecione...</option>
        <?php foreach ($pacientes as $p): ?>
            <option value="<?= $p['id_paciente'] ?>"><?= htmlspecialchars($p['nome']) ?></option>
        <?php endforeach; ?>
    </select><br><br>

    Médico:
    <select name="id_medico" required>
        <option value="">Selecione...</option>
        <?php foreach ($medicos as $m): ?>
            <option value="<?= $m['id_medico'] ?>"><?= htmlspecialchars($m['nome']) ?> - <?= htmlspecialchars($m['especialidade']) ?></option>
        <?php endforeach; ?>
    </select><br><br>

    Data da consulta: <input type="date" name="data_consulta" required><br><br>
    Hora da consulta: <input type="time" name="hora_consulta" required><br><br>

    <button type="submit">Agendar</button>
     

     <!-- Botão para voltar -->
        <a href="index.html" class="btn-voltar">⬅️ Voltar ao Início</a>
</form>