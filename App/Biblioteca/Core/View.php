<?php
namespace App\Biblioteca\Core;

class View {
    public static function render($nomeView, $dados = []) {
        extract($dados);
        
        $headerPath = __DIR__ . "/../../../Views/templates/partials/header.php";
        $footerPath = __DIR__ . "/../../../Views/templates/partials/footer.php";
        $viewPath = __DIR__ . "/../../../Views/templates/{$nomeView}.php";

        if (file_exists($headerPath)) require_once $headerPath;
        if (file_exists($viewPath)) require_once $viewPath;
        if (file_exists($footerPath)) require_once $footerPath;
    }
}
