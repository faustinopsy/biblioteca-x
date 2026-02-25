# 📚 Biblioteca MVP - Documentação Técnica e Arquitetural

## 1. Visão Geral do Projeto
O sistema **Biblioteca MVP** é uma aplicação focada no cadastramento ágil de livros, permitindo ao usuário escanear o código de barras (ISBN) utilizando a câmera do dispositivo, buscar dados do livro automaticamente na web e salvá-los em um banco de dados local.

## 2. Estrutura de Pastas (Padrão MVC)
O projeto foi migrado de uma estrutura estática (apenas HTML, CSS e JS) para um modelo arquitetural poderoso baseado em **M**odel-**V**iew-**C**ontroller usando PHP 8.

```text
/biblioteca-x
├── App/                # Toda a lógica back-end sob o namespace App\Biblioteca
│   └── Biblioteca/
│       ├── Controllers/ # Classes intermediárias que gerenciam Requisições (Web e API)
│       ├── Core/        # Utilitários globais (Gerenciador de Arquivos, Redirect, View Engine)
│       ├── Database/    # Conexão Singleton com o banco de dados (SQLite) e configurações
│       ├── Models/      # Acesso aos dados. Ex: Livro.php executa os INSERTS e SELECTS
│       ├── Rotas/       # Definição dos endpoints REST usando Bramus/Router
│       └── Services/    # Regras de Negócio e Lógica Avançada (Padrão Strategy de buscas)
├── css/                 # Estilos Vanilla baseados no conceito "Mobile First" e "Design Premium"
├── js/                  # Módulos frontend ES6 responsáveis pela Ui, Scanner (QuaggaJS) e Comunicação com API interna (Fetch)
├── database/            # Arquivo físico do banco de dados (biblioteca.sqlite)
├── Views/               # Código HTML mesclado com PHP, contendo os templates (View)
├── vendor/              # Dependências nativas PHP processadas pelo Composer
├── index.php            # Entry-point (Porta de Entrada) principal do projeto
└── composer.json        # Arquivo de gerenciamento de dependências e namespaces (PSR-4)
```

## 3. Bibliotecas e Tecnologias Utilizadas

### No Back-end (PHP)
- **Bramus Router:** Roteador super leve para gerenciar URIs limpas e métodos REST.
- **GuzzleHttp:** Um poderoso cliente HTTP usado para requisições de buscar em APIs externas com segurança e gerenciamento de certificados.
- **SQLite (PDO):** Banco de dados relacional e portável, excelente para um MVP que não necessita de um servidor MySQL dedicado ainda.

### No Front-end (JavaScript e CSS)
- **QuaggaJS:** Biblioteca de visão computacional (CV) adaptada na arquitetura que lê o vídeo em tempo real procurando por padrões de código EAN-13 (ISBN).
- **ES6 Modules:** O código front-end está modularizado (api.js, compressor.js, scanner.js, ui.js, app.js) separando as lógicas e o contexto global.
- **CSS Vanilla (Custom Properties):** Design "Glassmorphism" desenvolvido com variáveis raízes mantendo tudo rápido e fluido, sem Tailwind ou Bootstrap pesados.

## 4. Como Instalar e Executar

Este projeto foi construído para ser simples de iniciar, necessitando apenas do PHP e do Composer instalados na máquina.

1. **Clone ou baixe** este repositório para a sua máquina.
2. Abra o terminal na pasta raiz do projeto (`/biblioteca-x`).
3. Instale as dependências executando o Composer:
   ```bash
   composer install
   ```
4. Inicie o servidor embutido do PHP apontando para a raiz do projeto:
   ```bash
   php -S localhost:8000
   ```
5. Acesse no seu navegador: `http://localhost:8000`. 
   > **Nota:** Conceda permissão de uso da câmera quando o navegador solicitar para testar o escaneamento de um livro.

## 5. Fluxo de Dados e Requisições

Abaixo está o diagrama do fluxo de informações (Sequence Diagram) de ponta a ponta quando um usuário faz o scan do livro.

```mermaid
sequenceDiagram
    participant User as Usuário (Navegador)
    participant Front as Frontend (js/app.js)
    participant InternalAPI as Roteador (index.php) -> ApiController
    participant StrategyContext as BookSearchContext
    participant Google as API (Google Books)
    participant OpenLib as API (Open Library)
    participant Amazon as Scraping (Amazon BR)
    
    User->>Front: Câmera focalizada no Código
    Front->>Front: Valida checksum do ISBN (matemática EAN-13)
    Front->>InternalAPI: GET /api/buscar/{isbn}
    InternalAPI->>StrategyContext: search(isbn)
    
    StrategyContext->>Google: GET /volumes?q=isbn:{isbn}
    alt Sucesso no Google
        Google-->>StrategyContext: JSON com Dados do Livro
    else 429 Limit Exceeded / Erro
        Google-->>StrategyContext: Falha (Null)
        StrategyContext->>OpenLib: GET /api/books?bibkeys=ISBN:{isbn}
        
        alt Sucesso no Open Library
            OpenLib-->>StrategyContext: JSON com Dados do Livro
        else Não encontrado
            OpenLib-->>StrategyContext: Falha (Null)
            StrategyContext->>Amazon: Scraping (GET /s?k={isbn})
            Amazon-->>StrategyContext: Título, Autor e Imagem extraídos via Regex do HTML
        end
    end
    
    StrategyContext-->>InternalAPI: Livro Formatado Associativo Array
    InternalAPI-->>Front: JSON {status: true, data: {...}}
    Front->>Front: UI renderiza a foto do livro e os dados ( fillForm() )
    User->>InternalAPI: (Submete formulário final + Foto Câmera webp via Form-Data)
    InternalAPI->>InternalAPI: Processa a View ou Redireciona
```

## 6. Padrão Strategy e Busca em Cascata

A lógica de busca de livros implementou o **Design Pattern "Strategy"**. Ele foi utilizado na pasta `Services/BookSearch`.

**Por que este padrão?**
Como depender exclusivamente de uma API para capturar dados abertos (ISBN) é muito falho, precisamos de um mecanismo "Fallback". O Strategy Context possui uma "coleção" de estratégias:
1. `GoogleBooksStrategy`: Regra inicial, rápida. (Pode cair caso atinja seu limite de cotas).
2. `OpenLibraryStrategy`: O "Plano B". Muito confiável, mas o banco é voltado mais para livros americanos/europeus. Pode ser que falhe para obras BR locais muito obscuras.
3. `AmazonStrategy`: O herói final ("Plano C"). Já que os APIs oficiais falharam, esta classe entra na Amazon e finge ser um navagedor, usando Expressões Regulares (Regex avançadas) lendo diretamente o código-fonte gerado e minerando as posições estruturais onde o título e o autor sempre costumam estar colocados na Amazon Brasil.

**Por que as integrações estão sendo feitas pelo Back-end invés de Front-end (Fetch em JS)?**
1. **Limites Severos de CORS:** A maioria das APIs, como a da Amazon, simplesmente rejeitam que o seu javascript "minere" dados do site deles direto do JS local através da restrição chamada "Cross-Origin Resource Sharing". 
2. **Proteção de Chaves (Security):** O front-end exporia suas chaves secretas de APIs (como do Google, caso pague/configure uma) na aba "Rede/Network" do desenvolvedor.
3. **Poder Resiliente (Web Scraping):** Usar classes PHP (`GuzzleHttp`) nos permite manipular cabeçalhos e desabilitar verificação de SSL que quebra scripts baseados em browser, assim contornando bloqueios de forma camuflada.

## 7. A API de Livros do Google

Atualmente, o app solicita os dados à URL pública do Google Books. Entretanto, essa rota anônima restringe usuários baseada no IP, resultando no **Erro 429 - Quota Exceeded (Too Many Requests)**.

**Como tornar efetivo configurando a Cota no Google Console:**
1. Acesse o **[Google Cloud Console](https://console.cloud.google.com/)**.
2. Faça login, desça na lateral, e crie um **Novo Projeto** (Ex: "Biblioteca Scanner API").
3. Acesse a guia **"APIs e Serviços"** -> **Biblioteca**. Pesquise por "Books API" e habilite.
4. Volte nas permissões desse projeto e acesse a guia **"Credenciais"**.
5. Clique no botão de criar *chave de API* (API Key).
6. Copie a chave (se parece com `AIzaSyB...`).

### Onde Configurar a Chave no Software
Para maior segurança, este sistema foi preparado de tal forma que o seu arquivo `GoogleBooksStrategy.php` (`App/Biblioteca/Services/BookSearch/Strategies/GoogleBooksStrategy.php`) possui um campo próprio para testagem dessa chave.

```php
// Arquivo: App/Biblioteca/Services/BookSearch/Strategies/GoogleBooksStrategy.php
$apiKey = ''; // INSIRA A CHAVE AQUI Ex: 'AIzaSyBN1...'
```

### Locais recomendados para ocultar as Chaves
Num ambiente de QA/Produção Corporativa, as chaves **JAMAIS** devem existir escritas literalmente ("hard-code") no código fonte do `.php`. Sugestões de locais alternativos para abrigar esse "segredo":
1. **Variáveis de Ambiente (`.env`)**: Crie um arquivo `.env` na raiz do projeto (injeto na memória via biblioteca `vlucas/phpdotenv`) e referencie no PHP como `$_ENV['GOOGLE_API_KEY']`.
2. **Constantes do Sistema (`Database/Config.php`)**: Os Arrays também poderiam gerenciar as credenciais restritas do seu servidor seguro.

## 8. Análise de QA (Garantia da Qualidade) e Teste de Segurança (Security Analysis)

Como analista, foi identificada a solidez conceitual inicial robusta em diversos setores, mas existem pontos potenciais a serem tratados para um deploy em Produção (V2 do sistema da Ferramenta):

**Pontos Prós Reforçados e Implementados:**
- **Checksum Matemático Backend/Frontend Independente:** A camada do Scanner.JS possui um bloqueador numérico, o backend trata números limitando caracteres e previne sujeiras via Regex antes de despachar a lógica para a camada Strategy Context.
- **Isolamento e Ocultação:** A Amazon Scrapper mascara headers (`User-Agent` Chrome Fake Desktop e aceites de linguagens diversificadas) impedindo robôs da infraestrutura WAF AWS de detectar tráfegos agressivos em pequenas quantidades.
- **Validação Restrita de Imagens:** O Core do projeto no `FileManager.php` só aceita as formatações Mimes ('image/jpeg', 'image/png', 'image/webp') e extingue manipulação executável local, assim coibindo Upload de Shellcode PHP malicioso que tentaria controlar seu servidor remotamente.

**Melhorias Prioritárias para Segurança Web Sustentável (Security Assessment):**
1. **CSRF Tokens:** No momento, o formulário de envio HTML não tem proteção "Cross-Site Request Forgery". Significa que outras páginas da web abertas em guias vizinhas poderiam postar dados ocultamente em `/salvar` por seu navegador. Na V2, envie um Anti-Forgent Hash único (Token) em campos invisíveis oculto e cruze-os.
2. **Rate-Limiting (Brute-Force Limit) em Rotas APIs Próprias:** A sua nova API interna `GET localhost:8000/api/buscar/ISBN` pode ser acionada por bots alheios se tornada pública na web (vazamento), torrando sua cota e bloqueios Amazon/Google/Open. Recomenda-se um Middleware Bramus\Router que limite os IPs em algo em torno de "Máximo de 30 Requisições por Hora/IP". **(Observação: Esta regra pode ser ignorada caso essa rota `/api/buscar` seja alocada estritamente dentro de uma Área Admin protegida por login na V2).**
3. **XSS e Sanitização Estrita:** Embora as visualizações parciais (`home.php` e `sucesso.php`) já contem com uso massivo de `htmlspecialchars(...)` para estampar variáveis na tela (garantindo imunidade de injeção JavaScript DOM), todas as variáves do Controller `WebController.php` inseridas e pescadas do `$_POST` deveriam passar pelo crivo mais rigoroso (uso do nativo `filter_input`) a fim de validar as tipagens e rejeitar quebras SQL e scripts injetados profundamente.
4. **Armazenamento Seguro e Migração de Banco (`.sqlite` -> MySQL):** O Banco File-Based localiza-se na raiz em `database/biblioteca.sqlite`. Apesar das proteções intrínsecas ao Servidor e ser conveniente localmente para esse MVP de testes e validação, **recomenda-se fortemente a migração para um banco MySQL** em uma distribuição Web massiva no Servidor em Produção. Se optar por manter o SQLite temporariamente no apache HTTPd ou Nginx, a pasta `/database` deve obrigatoriamente abrigar regras (`.htaccess` com `Require all denied`) bloqueando estritamente qualquer Dowload e extração exposta direta pela barra de URL externa. O mesmo se atenta ao isolamento de Uploads em `/uploads`.
