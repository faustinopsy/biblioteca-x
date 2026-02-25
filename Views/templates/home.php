        <!-- HEADER (Home) -->
        <header id="main-header">
            <button class="icon-btn" style="opacity: 0; pointer-events: none;">
                <span class="material-symbols-outlined">menu</span>
            </button>
            <button class="icon-btn" style="opacity: 0; pointer-events: none;">
                <span class="material-symbols-outlined">account_circle</span>
            </button>
        </header>

        <!-- VIEW 1: HOME -->
        <div id="home-view" class="view active">
            <h1 class="hero-title" style="margin-bottom: 40px;">Sua<br>Biblioteca</h1>

            <div class="upload-card" id="btn-open-scanner" style="margin-top: 10px;">
                <div class="icon-circle">
                    <span class="material-symbols-outlined" style="color: white;">add</span>
                </div>
                <h2>Escanear Livro</h2>
                <p>Adicione um livro escaneando seu código de barras (ISBN) através de sua câmera.</p>
            </div>

            <?php if (!empty($livros)): ?>
                <h3 style="margin-top:30px; margin-bottom: 10px; font-size: 18px;">Livros Cadastrados:</h3>
                <div style="display:flex; flex-direction: column; gap: 10px; max-height: 300px; overflow-y:auto; padding-bottom:20px;">
                    <?php foreach($livros as $l): ?>
                        <div style="background: white; border: 1px solid #e5e5ea; border-radius: 12px; padding: 12px; display:flex; gap: 12px; align-items: center;">
                            <?php if(!empty($l['capa_url']) && $l['capa_url'] !== 'N/A'): ?>
                                <img src="<?= htmlspecialchars($l['capa_url']) ?>" style="width: 50px; height: 70px; object-fit: cover; border-radius: 4px;">
                            <?php else: ?>
                                <div style="width: 50px; height: 70px; background: #eee; display:flex; align-items:center; justify-content:center; border-radius: 4px;">
                                    <span class="material-symbols-outlined" style="color: #ccc;">book</span>
                                </div>
                            <?php endif; ?>
                            <div>
                                <h4 style="margin:0; font-size: 14px; font-weight: 600;"><?= htmlspecialchars($l['titulo']); ?></h4>
                                <p style="margin:0; font-size: 12px; color: #8e8e93;"><?= htmlspecialchars($l['autor']); ?></p>
                                <p style="margin:0; font-size: 10px; color: #aaa;">ISBN: <?= htmlspecialchars($l['isbn']); ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- VIEW 2: SCANNER -->
        <div id="scanner-view" class="view">
            <div class="scanner-header">
                <button class="icon-btn" id="btn-cancel-scanner">
                    <span class="material-symbols-outlined">arrow_back</span>
                </button>
                <div class="finish-btn" id="btn-cancel-scanner-finish">Fechar</div>
            </div>

            <div id="interactive" class="viewport">
                <!-- Quagga injeta o video e canvas aqui -->
            </div>
            
            <div class="scanner-overlay">
                <div class="overlay-text">APONTE PARA O CÓDIGO DE BARRAS</div>
            </div>

            <p id="status-msg">Iniciando câmera...</p>

            <div class="scanner-bottom-bar">
                <span class="scanner-action-text" style="opacity: 0;">LER</span>
                <div class="shutter-btn" id="btn-shutter"></div>
                <span class="scanner-action-text" style="opacity: 0;">LER</span>
            </div>
        </div>

        <!-- VIEW 3: FORM -->
        <div id="form-view" class="view">
            <div class="form-header">
                <button class="icon-btn" id="btn-back-home" style="margin-left: -8px;">
                    <span class="material-symbols-outlined">arrow_back</span>
                </button>
                <h2>Livro Encontrado</h2>
            </div>

            <form id="book-form" action="/salvar" method="POST" enctype="multipart/form-data">
                <div id="capa-preview-container">
                    <img id="capa-preview" src="" alt="Capa do livro">
                </div>
                <input type="hidden" id="capa_url" name="capa_url">
                <div class="form-group">
                    <label>ISBN Lido</label>
                    <input type="text" id="isbn" name="isbn" readonly>
                </div>

                <div class="form-group">
                    <label>Foto da Capa</label>
                    <input type="file" id="foto_livro" name="foto_livro" accept="image/*" capture="environment">
                    <div id="upload-feedback" style="margin-top: 10px; font-size: 13px; color: var(--text-secondary);">
                        <div id="infoCompressed" style="margin-top: 5px;"></div>
                        <img id="previewCompressed"
                            style="display:none; max-width: 100px; margin-top: 5px; border-radius: 4px;">
                    </div>
                </div>
                <div class="form-group">
                    <label>Título</label>
                    <input type="text" id="titulo" name="titulo" required>
                </div>
                <div class="form-group">
                    <label>Autor(es)</label>
                    <input type="text" id="autor" name="autor">
                </div>
                <div class="form-group">
                    <label>Descrição</label>
                    <textarea id="descricao" name="descricao" rows="4"></textarea>
                </div>
                <div id="status-fonte"></div>
                <button type="submit" class="btn-submit">Salvar Livro</button>
            </form>
        </div>
