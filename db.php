<?php
// Configuração de conexão com o banco
$host = "localhost";   // servidor do banco
$user = "root";        // usuário do banco
$pass = "";            // senha (deixe vazio se não tiver)
$db   = "teste_markdown";    // nome do banco que criamos

// Criando a conexão
$conn = new mysqli($host, $user, $pass, $db);

// Verifica se deu erro
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}
?>
