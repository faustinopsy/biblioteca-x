<div style="padding: 24px; text-align: center; flex: 1; display:flex; flex-direction: column; align-items:center; justify-content:center;">
    <span class="material-symbols-outlined" style="font-size: 64px; color: #28a745; margin-bottom: 20px;">check_circle</span>
    <h1 style="font-size: 24px; margin-bottom: 20px;">Sucesso!</h1>
    <p style="margin-bottom: 30px;">O livro <strong><?= htmlspecialchars($titulo) ?></strong> foi salvo no banco de dados MVC.</p>
    
    <?php if(!empty($capa_url) && $capa_url !== 'N/A'): ?>
        <img src="<?= htmlspecialchars($capa_url) ?>" style="max-width: 150px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); margin-bottom: 30px;">
    <?php endif; ?>

    <a href="/" style="display:inline-block; padding: 16px 32px; background: var(--primary); color: white; border-radius: 20px; text-decoration: none; font-weight: 600;">Voltar ao Início</a>
</div>
