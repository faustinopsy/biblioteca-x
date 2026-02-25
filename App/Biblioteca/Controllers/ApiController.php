<?php

namespace App\Biblioteca\Controllers;

use App\Biblioteca\Services\BookSearch\BookSearchContext;
use App\Biblioteca\Services\BookSearch\Strategies\GoogleBooksStrategy;
use App\Biblioteca\Services\BookSearch\Strategies\OpenLibraryStrategy;
use App\Biblioteca\Services\BookSearch\Strategies\AmazonStrategy;

class ApiController {
    
    public function buscarLivro(string $isbn) {
        // Limpar ISBN (remover traços)
        $isbnLimpo = preg_replace('/[^0-9X]/i', '', $isbn);
        
        $searchContext = new BookSearchContext();
        // A Ordem aqui define a prioridade de busca em caso de falha.
        // Google Books -> Open Library -> Amazon
        $searchContext->addStrategy(new GoogleBooksStrategy());
        $searchContext->addStrategy(new OpenLibraryStrategy());
        $searchContext->addStrategy(new AmazonStrategy());
        
        $resultado = $searchContext->search($isbnLimpo);
        
        header('Content-Type: application/json; charset=utf-8');
        if ($resultado) {
            echo json_encode(["status" => true, "data" => $resultado]);
        } else {
            echo json_encode(["status" => false, "message" => "Livro não encontrado em nenhuma das fontes API."]);
        }
        exit;
    }
}
