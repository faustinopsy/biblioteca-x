<?php
namespace App\Biblioteca\Rotas;

class Rotas
{
    public static function get()
    {
        return [
            "GET" => [
                "/" => "WebController@index",
                "/api/buscar/(\d+|[\d-]+)" => "ApiController@buscarLivro" // Captura ISBN numérico com ou sem traços
            ],
            
            "POST" => [
                "/salvar" => "WebController@salvar"
            ]
        ];
    }
}
