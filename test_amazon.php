<?php
require 'vendor/autoload.php';
use GuzzleHttp\Client;
$client = new Client([
    'headers' => [
        'User-Agent'      => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/114.0.0.0 Safari/537.36',
        'Accept-Language' => 'pt-BR,pt;q=0.9,en-US;q=0.8,en;q=0.7',
    ],
    'verify' => false 
]);
$isbn = "9788575228173";
$response = $client->get("https://www.amazon.com.br/s?k={$isbn}");
$html = $response->getBody()->getContents();
file_put_contents("amazon_test.html", $html);
echo "HTML salvo. Tamanho: " . strlen($html);
