<?php
namespace App\Biblioteca\Services\BookSearch\Strategies;

use App\Biblioteca\Services\BookSearch\SearchStrategyInterface;
use GuzzleHttp\Client;
use Throwable;

class GoogleBooksStrategy implements SearchStrategyInterface {
    public function searchByIsbn(string $isbn): ?array {
        try {
            $client = new Client(['verify' => false]);
            
            // TODO: Inserir a chave gerada no Google Cloud Console (APIs & Services -> Books API -> API Key)
            // Em produção, busque isso de um env / config protegido. Ex: $_ENV['GOOGLE_BOOKS_API_KEY']
            $apiKey = ''; 
            
            $url = "https://www.googleapis.com/books/v1/volumes?q=isbn:{$isbn}";
            if (!empty($apiKey)) {
                $url .= "&key={$apiKey}";
            }

            $response = $client->get($url);

            if ($response->getStatusCode() === 200) {
                $data = json_decode($response->getBody(), true);
                if (!empty($data['items']) && count($data['items']) > 0) {
                    $info = $data['items'][0]['volumeInfo'];
                    
                    return [
                        'isbn'      => $isbn,
                        'titulo'    => $info['title'] ?? '',
                        'autor'     => isset($info['authors']) ? implode(', ', $info['authors']) : '',
                        'descricao' => $info['description'] ?? '',
                        'capa_url'  => isset($info['imageLinks']) ? ($info['imageLinks']['thumbnail'] ?? '') : '',
                        'fonte'     => 'Google Books'
                    ];
                }
            }
        } catch (Throwable $e) {
            // Logar falha silenciosamente
            error_log("GoogleBooks falhou para {$isbn}: " . $e->getMessage());
        }
        return null;
    }
}
