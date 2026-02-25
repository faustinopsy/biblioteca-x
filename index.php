<?php
namespace App\Biblioteca;

require __DIR__ ."/vendor/autoload.php";

use App\Biblioteca\Rotas\Rotas;
use Bramus\Router\Router;

$router = new Router();

// Configurar Base Path dinamicamente
$scriptName = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
$router->setBasePath($scriptName);

$rotas = Rotas::get();
$router->setNamespace('\App\Biblioteca\Controllers');

foreach ($rotas as $metodoHttp => $rota) {
    foreach ($rota as $uri => $acao) {
        $metodoBramus = strtolower($metodoHttp);
        $router->{$metodoBramus}($uri, $acao);
    }
}

$router->set404(function () {
    header($_SERVER['SERVER_PROTOCOL'] . ' 404 Not Found');
    echo "<h1>404 Página não encontrada</h1>";
});

try {
    $router->run();
} catch (\Throwable $e) {
    header($_SERVER['SERVER_PROTOCOL'] . ' 500 Internal Server Error');
    error_log($e->getMessage());
    echo "<h1>500 Erro Interno</h1><p>{$e->getMessage()}</p>";
}
