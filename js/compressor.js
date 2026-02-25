(function () {
    function initCompressor() {
        const input = document.getElementById('foto_livro');
        const outputDiv = document.getElementById('infoCompressed');
        const previewImg = document.getElementById('previewCompressed');

        if (!input || !outputDiv || !previewImg) {
            return;
        }

        input.addEventListener('change', async (e) => {
            const file = e.target.files[0];
            if (!file) return;

            document.getElementById('capa_url').value = '';
            document.getElementById('capa-preview-container').style.display = 'none';

            if (file.type === 'image/webp' && file.name.endsWith('.webp')) {
                previewImg.style.display = 'block';
                previewImg.src = URL.createObjectURL(file);
                outputDiv.innerHTML = "<span style='color:#16a34a;font-weight:700;'>Imagem já em formato WebP.</span>";
                return;
            }

            outputDiv.innerHTML = "Processando compressão...";

            try {
                const result = await compressImage(file);

                previewImg.style.display = 'block';
                previewImg.src = URL.createObjectURL(result.file);

                const colorBox = `<span style="display:inline-block;width:14px;height:14px;background:${result.meta.dominantColor};border-radius:3px;border:1px solid #ccc;vertical-align:middle;margin-left:4px;"></span>`;

                outputDiv.innerHTML = `
                Tamanho final (WebP): ${(result.meta.compressedSize / 1024).toFixed(2)} KB<br>
                Dimensões: ${result.meta.finalWidth} × ${result.meta.finalHeight} px<br>
                Cor: ${result.meta.dominantColor} ${colorBox}<br>
                <span style="color:#16a34a;font-weight:700;">Pronto para envio!</span>
                `;

                const dataTransfer = new DataTransfer();
                dataTransfer.items.add(result.file);
                input.files = dataTransfer.files;

            } catch (err) {
                console.error(err);
                outputDiv.innerHTML = "<span style='color:red;'>Erro ao processar a imagem.</span>";
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener("DOMContentLoaded", initCompressor);
    } else {
        initCompressor();
    }
})();

function getAverageColor(ctx, width, height) {
    const imageData = ctx.getImageData(0, 0, width, height);
    const data = imageData.data;
    let r = 0, g = 0, b = 0, count = 0;
    for (let i = 0; i < data.length; i += 40) {
        r += data[i]; g += data[i + 1]; b += data[i + 2]; count++;
    }
    r = Math.floor(r / count); g = Math.floor(g / count); b = Math.floor(b / count);
    return "#" + ((1 << 24) + (r << 16) + (g << 8) + b).toString(16).padStart(6, '0');
}

async function compressImage(file, quality = 0.8, maxWidth = 800) {
    return new Promise((resolve, reject) => {
        if (!file.type.match(/image.*/)) { reject(new Error("O arquivo não é uma imagem.")); return; }
        const reader = new FileReader();
        reader.readAsDataURL(file);
        reader.onload = (event) => {
            const img = new Image();
            img.src = event.target.result;
            img.onload = () => {
                const originalWidth = img.naturalWidth;
                const originalHeight = img.naturalHeight;
                let width = originalWidth, height = originalHeight;
                if (width > maxWidth) { height = Math.round((height * maxWidth) / width); width = maxWidth; }
                const canvas = document.createElement('canvas');
                canvas.width = width; canvas.height = height;
                const ctx = canvas.getContext('2d');
                ctx.drawImage(img, 0, 0, width, height);
                const dominantColor = getAverageColor(ctx, width, height);
                canvas.toBlob((blob) => {
                    if (!blob) { reject(new Error("Erro ao processar.")); return; }
                    const newName = file.name.replace(/\.[^/.]+$/, "") + ".webp";
                    const newFile = new File([blob], newName, { type: "image/webp", lastModified: Date.now() });
                    resolve({ file: newFile, meta: { originalSize: file.size, compressedSize: newFile.size, originalWidth, originalHeight, finalWidth: width, finalHeight: height, dominantColor } });
                }, 'image/webp', quality);
            };
            img.onerror = (err) => reject(err);
        };
        reader.onerror = (err) => reject(err);
    });
}
