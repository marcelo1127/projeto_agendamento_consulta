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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'];
    $especialidade = $_POST['especialidade'];

    $sql = "INSERT INTO tb_medico (nome, especialidade) VALUES (?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nome, $especialidade]);

    echo "✅ Médico cadastrado com sucesso!";
}
?>
<form method="post">
    <h2>Cadastrar Médico</h2>
    Nome: <input type="text" name="nome" required><br><br>
    Especialidade: <input type="text" name="especialidade"><br><br>
    <button type="submit">Salvar</button>
     <!-- Botão para voltar -->
        <a href="index.html" class="btn-voltar">⬅️ Voltar ao Início</a>
</form>