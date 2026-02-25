<?php
namespace App\Biblioteca\Services\BookSearch;

interface SearchStrategyInterface {
    /**
     * Tenta buscar um livro pelo ISBN.
     * Retorna um array com os dados ou null se não encontrar.
     * @param string $isbn
     * @return array|null
     */
    public function searchByIsbn(string $isbn): ?array;
}
