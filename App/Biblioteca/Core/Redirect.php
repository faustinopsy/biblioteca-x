<?php
namespace App\Biblioteca\Core;

class Redirect {
    public static function redirecionarPara($url) {
        header("Location: /" . ltrim($url, '/'));
        exit;
    }
}
