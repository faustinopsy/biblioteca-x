export async function buscarDadosLivro(isbn) {
    try {
        // Agora chamamos a nossa própria API interna MVC
        let response = await fetch(`/api/buscar/${isbn}`);
        let json = await response.json();

        if (json.status && json.data) {
            return json.data;
        } else {
            console.error(json.message);
        }
    } catch (error) {
        console.error("Erro na busca na API Interna:", error);
    }
    return null;
}
