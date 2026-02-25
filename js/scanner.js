let isScanning = false;

export function startScanner(targetSelector, onDetectCallback, onErrorCallback) {
    if (isScanning) return;
    
    Quagga.init({
        inputStream: {
            name: "Live",
            type: "LiveStream",
            target: document.querySelector(targetSelector),
            constraints: {
                facingMode: "environment",
                width: { ideal: 1280 },
                height: { ideal: 720 }
            }
        },
        locator: {
            patchSize: "medium",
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
        if (!detected && result.codeResult && result.codeResult.code) {
            detected = true;
            onDetectCallback(result.codeResult.code);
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
