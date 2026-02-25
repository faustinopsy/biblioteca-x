export async function buscarDadosLivro(isbn) {
    try {
        let response = await fetch(`https://www.googleapis.com/books/v1/volumes?q=isbn:${isbn}`);
        let data = await response.json();

        if (data.totalItems > 0) {
            return formatarDados(data.items[0].volumeInfo, "Google Books", isbn);
        } else {
            response = await fetch(`https://openlibrary.org/api/books?bibkeys=ISBN:${isbn}&format=json&jscmd=data`);
            data = await response.json();
            
            const key = `ISBN:${isbn}`;
            if (data[key]) {
                return formatarDadosOpenLibrary(data[key], "Open Library", isbn);
            }
        }
    } catch (error) {
        console.error("Erro na busca API:", error);
    }
    return null;
}

function formatarDados(info, fonte, isbn) {
    return {
        isbn: isbn,
        titulo: info.title || '',
        autor: info.authors ? info.authors.join(', ') : '',
        descricao: info.description || '',
        capa_url: (info.imageLinks && info.imageLinks.thumbnail) ? info.imageLinks.thumbnail : '',
        fonte: fonte
    };
}

function formatarDadosOpenLibrary(info, fonte, isbn) {
    return {
        isbn: isbn,
        titulo: info.title || '',
        autor: info.authors ? info.authors.map(a => a.name).join(', ') : '',
        descricao: info.notes || '',
        capa_url: (info.cover && info.cover.medium) ? info.cover.medium : '',
        fonte: fonte
    };
}
