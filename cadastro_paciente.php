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
    $telefone = $_POST['telefone'];

    $sql = "INSERT INTO tb_paciente (nome, telefone) VALUES (?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nome, $telefone]);

    echo "✅ Paciente cadastrado com sucesso!";
}
?>
<form method="post">
    <h2>Cadastrar Paciente</h2>
    Nome: <input type="text" name="nome" required><br><br>
    Telefone: <input type="text" name="telefone"><br><br>
    <button type="submit">Salvar</button>

    <!-- Botão para voltar -->
        <a href="index.html" class="btn-voltar">⬅️ Voltar ao Início</a>
</form>