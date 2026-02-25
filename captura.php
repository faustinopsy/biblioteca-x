<?php
// captura.php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $isbn = $_POST['isbn'] ?? 'N/A';
    $titulo = $_POST['titulo'] ?? 'N/A';
    $autor = $_POST['autor'] ?? 'N/A';
    $descricao = $_POST['descricao'] ?? 'N/A';
    $capa = $_POST['capa_url'] ?? 'N/A';

    // Aqui você faria o insert no banco de dados.
    // Para este MVP, vamos apenas exibir o que foi recebido:
    
    echo "<h1>Dados Recebidos com Sucesso!</h1>";
    echo "<p><strong>ISBN:</strong> $isbn</p>";
    echo "<p><strong>Título:</strong> $titulo</p>";
    echo "<p><strong>Autor:</strong> $autor</p>";
    echo "<p><strong>Descrição:</strong> $descricao</p>";
    echo "<img src='$capa' style='width: 150px;'>";
    
    echo "<br><br><a href='index.html'>Voltar para o Scanner</a>";
} else {
    echo "Método não permitido.";
}