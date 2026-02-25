<?php

namespace App\Biblioteca\Database;

class Config
{
    public static function get()
    {
        return [
            'database' => [
                'driver' => 'sqlite',
                'sqlite' => [
                    'path' => __DIR__ . '/../../../database/biblioteca.sqlite'
                ]
            ]
        ];
    }
}
