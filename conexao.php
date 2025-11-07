<?php
$host = "sql111.infinityfree.com"; // Host do MySQL no InfinityFree
$dbname = "if0_40359084_bdagendamento"; // Nome do banco criado
$user = "if0_40359084"; // Usuário do banco
$pass = "(Your vPanel Password)"; // Senha que você usa no painel InfinityFree

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Erro na conexão: " . $e->getMessage();
    exit;
}
?>
