<?php
include "db.php";

// Pega o ID da URL
$id = $_GET['id'];

// Se enviou o formulário
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $conteudo = $_POST['conteudo'];

    // Atualiza no banco
    $sql = "UPDATE textos SET conteudo='$conteudo' WHERE id=$id";
    if ($conn->query($sql)) {
        header("Location: index.php");
        exit;
    } else {
        echo "<p style='color:red;'>Erro: " . $conn->error . "</p>";
    }
}

// Busca o texto atual no banco
$result = $conn->query("SELECT * FROM textos WHERE id=$id");
$row = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Texto</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 700px;
            margin: 40px auto;
            background-color: #fff;
            padding: 25px 30px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            text-align: center;
            margin-bottom: 20px;
        }
        textarea {
            width: 100%;
            height: 200px;
            padding: 10px;
            font-family: monospace;
            font-size: 14px;
            border-radius: 5px;
            border: 1px solid #ccc;
            resize: vertical;
        }
        button {
            padding: 10px 20px;
            background-color: #28a745;
            color: #fff;
            border: none;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
        }
        button:hover {
            background-color: #218838;
        }
        a.back-link {
            display: inline-block;
            margin-top: 15px;
            text-decoration: none;
            color: #007BFF;
        }
        a.back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Editar Texto</h1>
        <form method="post">
            <textarea name="conteudo"><?php echo htmlspecialchars($row['conteudo']); ?></textarea><br><br>
            <button type="submit">Salvar Alterações</button>
        </form>
        <a href="index.php" class="back-link">⬅️ Voltar</a>
    </div>
</body>
</html>
