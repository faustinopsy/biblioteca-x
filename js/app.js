import { buscarDadosLivro } from './api.js';
import { startScanner, stopScanner } from './scanner.js';
import { showView, showStatus, fillForm } from './ui.js';

document.addEventListener('DOMContentLoaded', () => {
    const btnOpenScanner = document.getElementById('btn-open-scanner');
    const btnCancelScanner = document.getElementById('btn-cancel-scanner');
    const btnBackHome = document.getElementById('btn-back-home');
    const btnCancelScannerFinish = document.getElementById('btn-cancel-scanner-finish');

    if (btnOpenScanner) {
        btnOpenScanner.addEventListener('click', () => {
            showView('scanner-view');
            showStatus('Aguardando código de barras...');
            startScanner('#interactive', onBarcodeDetected, (err) => {
                showStatus('Erro na câmera: ' + err);
            });
        });
    }

    if (btnCancelScanner) {
        btnCancelScanner.addEventListener('click', () => {
            stopScanner();
            showView('home-view');
        });
    }

    if (btnCancelScannerFinish) {
        btnCancelScannerFinish.addEventListener('click', () => {
            stopScanner();
            showView('home-view');
        });
    }

    if (btnBackHome) {
        btnBackHome.addEventListener('click', () => {
            showView('home-view');
            document.getElementById('book-form').reset();
            document.getElementById('capa-preview-container').style.display = 'none';
        });
    }

    async function onBarcodeDetected(code) {
        stopScanner();

        showStatus(`ISBN ${code} detectado. Buscando...`);
        showView('form-view');

        fillForm({ isbn: code });

        const bookData = await buscarDadosLivro(code);
        if (bookData) {
            fillForm(bookData);
        } else {
            showStatus('Livro não encontrado. Preencha manualmente.');
        }
    }
});
