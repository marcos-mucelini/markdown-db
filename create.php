<?php
include "db.php"; // conexão

// Quando o formulário for enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $conteudo = $_POST['conteudo']; // pega o valor enviado

    // Insere no banco
    $sql = "INSERT INTO textos (conteudo) VALUES ('$conteudo')";
    if ($conn->query($sql)) {
        header("Location: index.php"); // volta pra lista
        exit;
    } else {
        echo "Erro: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Novo Texto</title>
</head>
<body>
    <h1>Novo Texto</h1>
    <form method="post">
        <!-- Campo textarea, pode receber HTML -->
        <textarea name="conteudo" rows="5" cols="50"></textarea><br><br>
        <button type="submit">Salvar</button>
    </form>
    <a href="index.php">⬅️ Voltar</a>
</body>
</html>
