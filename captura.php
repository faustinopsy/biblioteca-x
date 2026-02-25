<?php
// captura.php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $isbn = $_POST['isbn'] ?? 'N/A';
    $titulo = $_POST['titulo'] ?? 'N/A';
    $autor = $_POST['autor'] ?? 'N/A';
    $descricao = $_POST['descricao'] ?? 'N/A';
    $capa = $_POST['capa_url'] ?? '';

    // Verifica se uma foto foi enviada e converte para base64 para exibir
    if (isset($_FILES['foto_livro']) && $_FILES['foto_livro']['error'] === UPLOAD_ERR_OK) {
        $tmpName = $_FILES['foto_livro']['tmp_name'];
        $type = mime_content_type($tmpName); // Pega o mime type (image/webp)
        $data = file_get_contents($tmpName);
        $base64 = base64_encode($data);
        $capa = 'data:' . $type . ';base64,' . $base64;
    }

    if (empty($capa)) {
        $capa = 'N/A';
    }

    // Aqui você faria o insert no banco de dados.
    // Para este MVP, vamos apenas exibir o que foi recebido:
    
    echo "<h1>Dados Recebidos com Sucesso!</h1>";
    echo "<p><strong>ISBN:</strong> $isbn</p>";
    echo "<p><strong>Título:</strong> $titulo</p>";
    echo "<p><strong>Autor:</strong> $autor</p>";
    echo "<p><strong>Descrição:</strong> $descricao</p>";
    
    if ($capa !== 'N/A') {
        echo "<img src='$capa' style='max-width: 200px;'>";
    } else {
        echo "<p><strong>Capa:</strong> Nenhuma imagem fornecida.</p>";
    }
    
    echo "<br><br><a href='index.html'>Voltar para o Scanner</a>";
} else {
    echo "Método não permitido.";
}