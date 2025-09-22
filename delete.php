<?php
include "db.php";

// Pega o ID da URL
$id = $_GET['id'];

// Deleta do banco
$sql = "DELETE FROM textos WHERE id=$id";
if ($conn->query($sql)) {
    header("Location: index.php");
    exit;
} else {
    echo "Erro: " . $conn->error;
}
?>
