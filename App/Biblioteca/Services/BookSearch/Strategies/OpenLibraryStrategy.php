<?php
namespace App\Biblioteca\Services\BookSearch\Strategies;

use App\Biblioteca\Services\BookSearch\SearchStrategyInterface;
use GuzzleHttp\Client;
use Throwable;

class OpenLibraryStrategy implements SearchStrategyInterface {
    public function searchByIsbn(string $isbn): ?array {
        try {
            $client = new Client(['verify' => false]);
            $response = $client->get("https://openlibrary.org/api/books?bibkeys=ISBN:{$isbn}&format=json&jscmd=data");

            if ($response->getStatusCode() === 200) {
                $data = json_decode($response->getBody(), true);
                $key = "ISBN:{$isbn}";
                
                if (isset($data[$key])) {
                    $info = $data[$key];
                    
                    // Extrair autores
                    $autores = [];
                    if (isset($info['authors'])) {
                        foreach ($info['authors'] as $a) {
                            $autores[] = $a['name'];
                        }
                    }

                    return [
                        'isbn'      => $isbn,
                        'titulo'    => $info['title'] ?? '',
                        'autor'     => implode(', ', $autores),
                        'descricao' => $info['notes'] ?? '',
                        'capa_url'  => $info['cover']['medium'] ?? '',
                        'fonte'     => 'Open Library'
                    ];
                }
            }
        } catch (Throwable $e) {
            error_log("OpenLibrary falhou para {$isbn}: " . $e->getMessage());
        }
        return null;
    }
}
