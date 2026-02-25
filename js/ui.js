export function showView(viewId) {
    document.querySelectorAll('.view').forEach(v => {
        v.classList.remove('active');
    });
    const target = document.getElementById(viewId);
    if (target) {
        target.classList.add('active');
    }
}

export function showStatus(msg) {
    const statusEl = document.getElementById('status-msg');
    const fonteEl = document.getElementById('status-fonte');

    if (statusEl) {
        statusEl.innerText = msg;
    }
    if (fonteEl) {
        fonteEl.innerText = msg;
    }
    console.log("Status:", msg);
}

export function fillForm(data) {
    document.getElementById('isbn').value = data.isbn || '';

    if (data.titulo !== undefined) document.getElementById('titulo').value = data.titulo;
    if (data.autor !== undefined) document.getElementById('autor').value = data.autor;
    if (data.descricao !== undefined) document.getElementById('descricao').value = data.descricao;

    const previewContainer = document.getElementById('capa-preview-container');
    const img = document.getElementById('capa-preview');
    const capaUrlInput = document.getElementById('capa_url');

    if (data.capa_url) {
        img.src = data.capa_url;
        previewContainer.style.display = 'block';
        capaUrlInput.value = data.capa_url;
    } else if (data.titulo !== undefined) {
        previewContainer.style.display = 'none';
        capaUrlInput.value = '';
    }

    if (data.fonte) {
        showStatus(`Dados carregados via ${data.fonte}`);
    }
}
