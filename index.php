<?php
include "db.php"; // importa a conexão

// Consulta todos os textos
$result = $conn->query("SELECT * FROM textos ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Lista de Textos</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f5f5f5;
        }
        h1, h2 {
            color: #333;
        }
        a {
            text-decoration: none;
            color: #007BFF;
        }
        a:hover {
            text-decoration: underline;
        }
        .card {
            background-color: #fff;
            border: 1px solid #ddd;
            padding: 15px;
            margin: 15px 0;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .card pre {
            background-color: #f0f0f0;
            padding: 10px;
            overflow-x: auto;
            border-radius: 5px;
        }
        .actions {
            margin-top: 10px;
        }
        details summary {
            cursor: pointer;
            font-weight: bold;
            color: #007BFF;
            margin-bottom: 5px;
        }
        details[open] summary::after {
            content: " ▲";
        }
        details summary::after {
            content: " ▼";
        }
        textarea {
            width: 100%;
            padding: 8px;
            margin: 5px 0;
            border-radius: 5px;
            border: 1px solid #ccc;
            font-family: monospace;
        }
        button {
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }
        button[name="editar"] {
            background-color: #28a745;
            color: #fff;
        }
        button[name="editar"]:hover {
            background-color: #218838;
        }
        button[name="deletar"] {
            background-color: #dc3545;
            color: #fff;
        }
        button[name="deletar"]:hover {
            background-color: #c82333;
        }
        .top-link {
            display: inline-block;
            margin-bottom: 15px;
            padding: 8px 12px;
            background-color: #007BFF;
            color: #fff;
            border-radius: 5px;
        }
        .top-link:hover {
            background-color: #0069d9;
        }
    </style>
</head>
<body>
    <h1>Lista de Textos</h1>
    <a href="create.php" class="top-link">➕ Novo Texto</a>
    <hr>

    <h2>Notícias cadastradas</h2>
    <?php while($row = $result->fetch_assoc()): ?>
    <div class="card">
        <p><b>ID:</b> <?php echo $row["id"]; ?></p>
        
        <p><b>Markdown salvo:</b></p>
        <pre><?php echo htmlspecialchars($row["conteudo"]); ?></pre>

        <p><b>Visualização:</b></p>
        <!-- Botão para abrir em nova aba -->
        <p>
            <a href="view.php?id=<?php echo $row['id']; ?>" target="_blank">🔗 Ver em nova aba</a>
        </p>

        <!-- Editar -->
        <p>
            <a href="edit.php?id=<?php echo $row['id']; ?>">✏️ Editar notícia</a>
        </p>

        <!-- Deletar -->
        <form method="post" class="actions" onsubmit="return confirm('Tem certeza que deseja excluir?');">
            <input type="hidden" name="id" value="<?php echo $row["id"]; ?>">
            <button type="submit" name="deletar">🗑️ Excluir notícia</button>
        </form>
    </div>
    <?php endwhile; ?>
</body>
</html>
