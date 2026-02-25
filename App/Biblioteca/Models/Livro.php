<?php
namespace App\Biblioteca\Models;

use PDO;

class Livro
{
    private $db;
    
    public function __construct($db){
        $this->db = $db;
    }

    public function inserir(
        string $isbn,
        string $titulo,
        string $autor,
        string $descricao,
        string $capa_url
    ): int|false {
        $sql = "INSERT INTO tbl_livro
                    (isbn, titulo, autor, descricao, capa_url, criado_em)
                VALUES
                    (:isbn, :titulo, :autor, :descricao, :capa, CURRENT_TIMESTAMP)";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':isbn', $isbn);
        $stmt->bindParam(':titulo', $titulo);
        $stmt->bindParam(':autor', $autor);
        $stmt->bindParam(':descricao', $descricao);
        $stmt->bindParam(':capa', $capa_url);

        try {
            if ($stmt->execute()) {
                return (int) $this->db->lastInsertId();
            }
        } catch (\PDOException $e) {
            error_log("Erro ao inserir livro: " . $e->getMessage());
            // Provável erro de UNIQUE na coluna ISBN, ou sintaxe.
        }
        
        return false;
    }
    
    public function listar() {
        $sql = "SELECT * FROM tbl_livro ORDER BY criado_em DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
