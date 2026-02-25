<?php
namespace App\Biblioteca\Services\BookSearch\Strategies;

use App\Biblioteca\Services\BookSearch\SearchStrategyInterface;
use GuzzleHttp\Client;
use Throwable;

class AmazonStrategy implements SearchStrategyInterface {
    public function searchByIsbn(string $isbn): ?array {
        try {
            $client = new Client([
                // Fake user agent para não ser bloqueado instantaneamente
                'headers' => [
                    'User-Agent'      => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/114.0.0.0 Safari/537.36',
                    'Accept-Language' => 'pt-BR,pt;q=0.9,en-US;q=0.8,en;q=0.7',
                ],
                'verify' => false 
            ]);

            // Busca na amazon.com.br pela barra de pesquisa
            $response = $client->get("https://www.amazon.com.br/s?k={$isbn}");
            
            if ($response->getStatusCode() === 200) {
                $html = $response->getBody()->getContents();
                
                // Muito simples web scraping pra extrair o titulo da imagem
                // Em produção real, a PA-API da Amazon seria usada (precisa de tokens pagos/afiliado)
                
                $titulo = '';
                $capaUrl = '';
                $autor = '';
                
                // 1. Extrai a URL da imagem da Capa
                if (preg_match('/<img[^>]+class="[^"]*s-image[^"]*"[^>]+src="([^"]+)"/i', $html, $matches)) {
                    $capaUrl = $matches[1];
                }

                // 2. Extrai o Título Completo
                if (preg_match('/<h2[^>]*aria-label="([^"]+)"[^>]*>/i', $html, $matches)) {
                    $titulo = html_entity_decode($matches[1]);
                } else if (preg_match('/<span[^>]*class="[^"]*a-size-medium[^"]*a-text-normal[^"]*"[^>]*>([^<]+)<\/span>/is', $html, $matches)) {
                    $titulo = html_entity_decode(strip_tags($matches[1]));
                } else if (preg_match('/class="[^"]*a-size-base-plus[^"]*a-text-normal[^"]*">\s*<span>([^<]+)<\/span>/is', $html, $matches)) {
                    $titulo = html_entity_decode($matches[1]);
                }

                // Se ainda falhar, tenta o alt da imagem
                if (empty($titulo) && preg_match('/<img[^>]+class="[^"]*s-image[^"]*"[^>]+alt="([^"]+)"/i', $html, $matches)) {
                    $titulo = html_entity_decode($matches[1]);
                }

                // 3. Extrai o Autor
                // Opção A: <span class="a-size-base">por </span> <span class="a-size-base">NOME</span> (com \s* suportando quebras de linha)
                if (preg_match('/<span[^>]*>por\s*<\/span>\s*(?:<span[^>]*>|<a[^>]*>)([^<]+)/is', $html, $matches)) {
                    $autor = trim(html_entity_decode($matches[1]));
                } 
                // Opção B: <a class="a-size-base a-link-normal ...">NOME</a> (Perto do título)
                else if (preg_match('/<a[^>]*class="[^"]*a-size-base[^"]*a-link-normal[^"]*"[^>]*>([^<]+)<\/a>/is', $html, $matches)) {
                    $autor_candidato = trim(html_entity_decode($matches[1]));
                    if ($autor_candidato !== 'Edição Português' && $autor_candidato !== 'Mais opções de compra') {
                         $autor = $autor_candidato;
                    }
                }

                if (!empty($titulo) && !empty($capaUrl)) {
                    return [
                        'isbn'      => $isbn,
                        'titulo'    => trim($titulo),
                        'autor'     => $autor,    
                        'descricao' => '', // Descrição não vem na página de resultados da Amazon
                        'capa_url'  => $capaUrl,
                        'fonte'     => 'Amazon (Web Scrape)'
                    ];
                }
            }
            
        } catch (Throwable $e) {
            error_log("Amazon (Scrape) falhou para {$isbn}: " . $e->getMessage());
        }
        return null; // Fallback
    }
}
