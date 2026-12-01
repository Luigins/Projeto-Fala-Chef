<?php
require_once 'includes/auth.php';
exigirLogin();
require_once 'includes/funcoes.php';

$busca = trim($_GET['q'] ?? '');
$categoriaSelecionada = trim($_GET['categoria'] ?? '');
$resultadosReceitas = [];
$resultadosChefs = [];

if ($busca !== '' || $categoriaSelecionada !== '') {
    $resultadosReceitas = buscarReceitas($busca, $categoriaSelecionada);
    if ($busca !== '') {
        $resultadosChefs = listarChefs($busca);
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Fala Chef - Buscar</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <?php include 'includes/header.php'; ?>
  <div class="checker-top"></div>

  <main class="container">
    <form class="search-form" method="GET" action="buscar.php">
      <input
        type="text"
        name="q"
        class="search-input"
        placeholder="Receita, Ingrediente ou chef"
        value="<?= htmlspecialchars($busca) ?>"
      >
      <button type="submit" class="search-btn" title="Buscar">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
          <circle cx="11" cy="11" r="8"></circle>
          <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
        </svg>
      </button>
    </form>

    <?php if ($busca !== '' || $categoriaSelecionada !== ''): ?>
      <div class="results-box">
        <h3>Resultados <?= $categoriaSelecionada ? 'em ' . htmlspecialchars($categoriaSelecionada) : 'para "' . htmlspecialchars($busca) . '"' ?></h3>
        <?php if (empty($resultadosReceitas) && empty($resultadosChefs)): ?>
          <p style="color: var(--text-muted); font-size: 0.9rem;">Nenhum resultado encontrado.</p>
        <?php else: ?>
          <?php foreach ($resultadosChefs as $chef): ?>
            <div class="result-item">
              <div>
                <strong>Chef: <?= htmlspecialchars($chef['nome']) ?></strong>
                <div style="font-size: 0.82rem; color: var(--text-muted);"><?= htmlspecialchars($chef['pais']) ?> — <?= htmlspecialchars($chef['descricao']) ?></div>
              </div>
              <a href="chefs.php" class="btn-saiba-mais" style="margin-top:0;">Ver Chef</a>
            </div>
          <?php endforeach; ?>
          <?php foreach ($resultadosReceitas as $rec): ?>
            <div class="result-item">
              <div>
                <strong><?= htmlspecialchars($rec['titulo']) ?></strong>
                <div style="font-size: 0.82rem; color: var(--text-muted);">Por <?= htmlspecialchars($rec['chef']) ?> • <?= htmlspecialchars($rec['categoria']) ?></div>
                <div style="font-size: 0.8rem; margin-top: 4px;"><?= htmlspecialchars($rec['descricao']) ?></div>
              </div>
              <a href="receita.php?id=<?= (int)$rec['id'] ?>" class="btn-saiba-mais" style="margin-top:0; flex-shrink:0; margin-left:16px;">Saiba mais</a>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
        <div style="margin-top: 12px;">
          <a href="buscar.php" style="font-size: 0.82rem; color: var(--wine);">Limpar filtro</a>
        </div>
      </div>
    <?php endif; ?>

    <section class="categories-grid">
      <a href="chefs.php" class="category-card">
        <svg viewBox="0 0 24 24"><path d="M6 13.87A4 4 0 0 1 7.41 6a5.11 5.11 0 0 1 1.05-1.54 5 5 0 0 1 7.08 0A5.11 5.11 0 0 1 16.59 6 4 4 0 0 1 18 13.87V21H6Z"/><line x1="6" y1="17" x2="18" y2="17"/></svg>
        <span>Chefs</span>
      </a>

      <a href="buscar.php?categoria=Ingredientes" class="category-card">
        <svg viewBox="0 0 24 24"><path d="M2 22 16 8"/><path d="M3.47 12.53 5 11l1.53 1.53a3.5 3.5 0 0 1 0 4.94L5 19l-1.53-1.53a3.5 3.5 0 0 1 0-4.94Z"/><path d="M7.47 8.53 9 7l1.53 1.53a3.5 3.5 0 0 1 0 4.94L9 15l-1.53-1.53a3.5 3.5 0 0 1 0-4.94Z"/><path d="M11.47 4.53 13 3l1.53 1.53a3.5 3.5 0 0 1 0 4.94L13 11l-1.53-1.53a3.5 3.5 0 0 1 0-4.94Z"/><path d="M20 2h2v2a4 4 0 0 1-4 4h-2V6a4 4 0 0 1 4-4Z"/></svg>
        <span>Ingredientes</span>
      </a>

      <a href="buscar.php?categoria=Em alta" class="category-card">
        <svg viewBox="0 0 24 24"><path d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.072-2.143-.224-4.054 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.153.433-2.294 1-3a2.5 2.5 0 0 0 2.5 2.5z"/></svg>
        <span>Em alta</span>
      </a>

      <a href="buscar.php?categoria=Sobremesas" class="category-card">
        <svg viewBox="0 0 24 24"><path d="M20 21v-8a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v8"/><path d="M4 16s.5-1 2-1 2.5 2 4 2 2.5-2 4-2 2.5 2 4 2 2-1 2-1"/><path d="M2 21h20"/><path d="M7 8v2"/><path d="M12 8v2"/><path d="M17 8v2"/><path d="M7 4h.01"/><path d="M12 4h.01"/><path d="M17 4h.01"/></svg>
        <span>Sobremesas</span>
      </a>

      <a href="buscar.php?categoria=Salgados" class="category-card">
        <svg viewBox="0 0 24 24"><path d="M3 12h18"/><path d="M5 12v3a7 7 0 0 0 14 0v-3"/><path d="M8 12V7"/><path d="M12 12V5"/><path d="M16 12V8"/></svg>
        <span>Salgados</span>
      </a>

      <a href="buscar.php?categoria=Rapido" class="category-card">
        <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 14"/></svg>
        <span>Rapido</span>
      </a>

      <a href="buscar.php?categoria=Premiados" class="category-card">
        <svg viewBox="0 0 24 24"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
        <span>Premiados</span>
      </a>

      <a href="buscar.php?categoria=Postados recentemente" class="category-card">
        <svg viewBox="0 0 24 24"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
        <span>Postados<br>recentemente</span>
      </a>
    </section>

    <div class="brand-logo">
      <span class="top-word">FALA</span>
      <span class="bottom-word">Chef</span>
    </div>
  </main>
</body>
</html>
