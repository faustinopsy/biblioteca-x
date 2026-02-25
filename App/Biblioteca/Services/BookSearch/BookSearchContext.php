<?php
namespace App\Biblioteca\Services\BookSearch;

class BookSearchContext {
    /** @var SearchStrategyInterface[] */
    private array $strategies = [];

    public function addStrategy(SearchStrategyInterface $strategy) {
        $this->strategies[] = $strategy;
    }

    public function search(string $isbn): ?array {
        foreach ($this->strategies as $strategy) {
            $result = $strategy->searchByIsbn($isbn);
            if ($result !== null) {
                return $result; // Retorna o primeiro que achar (Fallback em cascata)
            }
        }
        return null; // Nenhum encontrou
    }
}
