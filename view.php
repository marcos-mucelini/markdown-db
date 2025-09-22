<?php
// Configuração do banco
$host = "localhost";
$user = "root";
$pass = "";
$db   = "teste_markdown";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

// Função Markdown -> HTML
function markdownToHtml($text) {
    // 1️⃣ Negrito
    $text = preg_replace('/\*\*(.*?)\*\*/', '<strong>$1</strong>', $text);

    // 2️⃣ Itálico
    $text = preg_replace('/\*(.*?)\*/', '<em>$1</em>', $text);

    // 3️⃣ Imagens
    $text = preg_replace('/!\[(.*?)\]\((.*?)\)/', '<img src="$2" alt="$1">', $text);

    // 4️⃣ Divide em parágrafos (linha em branco separa parágrafos)
    $paragraphs = preg_split('/\n\s*\n/', $text);

    foreach ($paragraphs as &$p) {
        // 5️⃣ Quebra de linha dentro do parágrafo
        $p = '<p>' . nl2br(trim($p)) . '</p>';
    }

    // Junta todos os parágrafos de volta
    return implode("\n", $paragraphs);
}

// Pegar ID e buscar notícia
$id = (int)($_GET["id"] ?? 0);
$result = $conn->prepare("SELECT conteudo FROM textos WHERE id=?");
$result->bind_param("i", $id);
$result->execute();
$res = $result->get_result();
$row = $res->fetch_assoc();
$result->close();

if (!$row) {
    die("Notícia não encontrada!");
}

$conteudo = markdownToHtml($row["conteudo"]);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Visualização da Notícia</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; line-height: 1.6; }
        img { max-width: 100%; height: auto; }
    </style>
</head>
<body>
    <?php echo $conteudo; ?>
</body>
</html>
