<?php
namespace App\Biblioteca\Database;

use PDO;
use PDOException;
use Exception;
use App\Biblioteca\Database\Config;

class Database {
    private static $instance = null;
    private $conn;
    private $config;

    private function __construct() {
        $this->config = Config::get();
        $dbConfig = $this->config['database'];
        $driver = $dbConfig['driver'];

        try {
            if ($driver === 'sqlite') {
                $sqliteConfig = $dbConfig['sqlite'];
                // Ensure directory exists
                $dir = dirname($sqliteConfig['path']);
                if (!is_dir($dir)) {
                    mkdir($dir, 0777, true);
                }
                
                $dsn = "sqlite:{$sqliteConfig['path']}";
                $this->conn = new PDO($dsn, null, null, [PDO::ATTR_PERSISTENT => true]);
                $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                
                $this->criarTabelasIniciais();
            }
        } catch(PDOException $exception) {
            echo "Erro de conexão PDO: " . $exception->getMessage();
        } catch(Exception $exception) {
            echo "Erro geral de conexão : " . $exception->getMessage();
        }
    }

    private function criarTabelasIniciais() {
        $sql = "CREATE TABLE IF NOT EXISTS tbl_livro (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            isbn TEXT UNIQUE NOT NULL,
            titulo TEXT NOT NULL,
            autor TEXT,
            descricao TEXT,
            capa_url TEXT,
            criado_em DATETIME DEFAULT CURRENT_TIMESTAMP
        )";
        $this->conn->exec($sql);
    }

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance->conn;
    }

    public static function destroyInstance(){
        self::$instance = null;
    }
}
