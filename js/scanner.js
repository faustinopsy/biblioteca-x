let isScanning = false;
let readCounts = {}; // Armazena a contagem de cada código lido

// Função matemática para validar formato EAN-13 e ISBN (Começado com 978/979)
function isValidISBN13(isbn) {
    // Limita estritamente ao tamanho e prefixo de livros
    if (!/^(978|979)\d{10}$/.test(isbn)) {
        return false;
    }
    let sum = 0;
    for (let i = 0; i < 12; i++) {
        sum += parseInt(isbn[i]) * (i % 2 === 0 ? 1 : 3);
    }
    let checkDigit = 10 - (sum % 10);
    if (checkDigit === 10) checkDigit = 0;
    return checkDigit === parseInt(isbn[12]);
}

export function startScanner(targetSelector, onDetectCallback, onErrorCallback) {
    if (isScanning) return;

    // Reseta as contagens a cada nova tentativa
    readCounts = {};

    Quagga.init({
        inputStream: {
            name: "Live",
            type: "LiveStream",
            target: document.querySelector(targetSelector),
            constraints: {
                facingMode: "environment",
                width: { ideal: 1280 },
                height: { ideal: 720 },
                aspectRatio: { min: 1, max: 2 } // Ajuda a focar melhor
            }
        },
        locator: {
            patchSize: "medium", // Tamanho do patch, medium balanceia velocidade e precisão
            halfSample: true
        },
        decoder: {
            readers: ["ean_reader"]
        },
        locate: true
    }, function (err) {
        if (err) {
            console.error(err);
            if (onErrorCallback) onErrorCallback(err);
            return;
        }
        Quagga.start();
        isScanning = true;
    });

    let detected = false;
    Quagga.onDetected(function (result) {
        if (detected) return;

        let code = result.codeResult.code;

        // 1. O código tem que ser válido matematicamente
        if (isValidISBN13(code)) {
            // 2. Sistema de votação: o código precisa ser lido com a mesma resposta pelo menos 3 vezes
            readCounts[code] = (readCounts[code] || 0) + 1;

            if (readCounts[code] >= 3) {
                detected = true;
                onDetectCallback(code);
            }
        }
    });
}

export function stopScanner() {
    if (isScanning) {
        Quagga.stop();
        isScanning = false;
        Quagga.offDetected();
    }
}
