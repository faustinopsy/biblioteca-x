<?php

namespace App\Biblioteca\Controllers;

use App\Biblioteca\Core\View;
use App\Biblioteca\Core\Redirect;
use App\Biblioteca\Core\FileManager;
use App\Biblioteca\Database\Database;
use App\Biblioteca\Models\Livro;

class WebController {
    
    public function index() {
        $db = Database::getInstance();
        $model = new Livro($db);
        $livrosCadastrados = $model->listar();
        
        View::render('home', [
            'livros' => $livrosCadastrados
        ]);
    }
    
    public function salvar() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            Redirect::redirecionarPara("/");
        }
        
        $isbn       = $_POST['isbn'] ?? '';
        $titulo     = $_POST['titulo'] ?? '';
        $autor      = $_POST['autor'] ?? '';
        $descricao  = $_POST['descricao'] ?? '';
        
        // Verifica se a capa_url foi enviada pelo formulario (API preencheu e nao enviou foto manual)
        $capa_url   = $_POST['capa_url'] ?? '';

        // Se uma imagem foi carregada manualmente, vamos salvar pra valer na pasta uploads
        if (isset($_FILES['foto_livro']) && $_FILES['foto_livro']['error'] === UPLOAD_ERR_OK) {
            try {
                // Pasta precisa existir, vai criar "uploads/capas" dentro de public ou na raiz
                // Para este MVC simples onde a raiz é servida pelo php -S, vamos considerar __DIR__ /../../../
                $fileManager = new FileManager(__DIR__ . '/../../../'); 
                $capa_url = '/' . $fileManager->salvarArquivo($_FILES['foto_livro'], 'uploads/capas');
            } catch (\Exception $e) {
                // Falhou o upload, o $capa_url ficará com o default inicial (vazio ou o vindo da api)
                error_log($e->getMessage());
            }
        }

        // Salvar no BD
        $db = Database::getInstance();
        $model = new Livro($db);
        $resultado = $model->inserir($isbn, $titulo, $autor, $descricao, $capa_url);

        if ($resultado) {
            // Sucesso no SQLite
            // Usar o próprio render para exibir a mensagem na view final MVP temporária, mas poderíamos redirecionar via session flash
            View::render('sucesso', [
                'titulo' => $titulo,
                'capa_url' => $capa_url
            ]);
        } else {
             echo "<h1>Erro ao salvar livro! Pode já existir com esse ISBN.</h1><br><a href='/'>Voltar</a>";
        }
    }
}
