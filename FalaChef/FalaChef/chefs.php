<?php
require_once 'includes/auth.php';
exigirLogin();
require_once 'includes/funcoes.php';

$buscaChef = trim($_GET['chef'] ?? '');
$chefs = listarChefs($buscaChef);

$sucesso = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Fala Chef - Escolha seu Chef</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <?php include 'includes/header.php'; ?>
  <div class="checker-top"></div>

  <main class="container">
    <h1 class="page-title">
      <span class="line1">Escolha</span>
      <span class="line2"><span class="small-sub">seu</span>Chef</span>
    </h1>

    <?php if ($sucesso): ?>
      <div class="alert-success"><?= htmlspecialchars($sucesso) ?></div>
    <?php endif; ?>

    <form class="search-form" method="GET" action="chefs.php" style="margin-bottom: 24px;">
      <input
        type="text"
        name="chef"
        class="search-input"
        placeholder="Nome do chef"
        value="<?= htmlspecialchars($buscaChef) ?>"
      >
      <button type="submit" class="search-btn" title="Buscar Chef">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
          <circle cx="11" cy="11" r="8"></circle>
          <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
        </svg>
      </button>
    </form>

    <h2 class="section-subtitle">Mais<br>Buscados</h2>

    <section class="chefs-grid">
      <?php foreach ($chefs as $chef): ?>
        <article class="chef-card">
          <div class="chef-info">
            <div class="chef-name">
              <span class="first"><?= htmlspecialchars($chef['primeiro_nome']) ?></span>
              <span class="last"><?= htmlspecialchars($chef['sobrenome']) ?></span>
            </div>

            <div class="chef-card-actions">
              <a href="buscar.php?q=<?= urlencode($chef['nome']) ?>" class="btn-saiba-mais">Saiba mais</a>

              <div class="chef-crud-links">
                <a href="gerenciar-chef.php?editar=<?= (int)$chef['id'] ?>#topo-form" class="btn-mini-edit">Editar</a>
                <form
                  method="POST"
                  action="gerenciar-chef.php"
                  class="inline-delete-form"
                  onsubmit="return confirm('Tem certeza que deseja excluir o chef <?= htmlspecialchars(addslashes($chef['nome']), ENT_QUOTES) ?>?');"
                >
                  <input type="hidden" name="acao" value="excluir">
                  <input type="hidden" name="id" value="<?= (int)$chef['id'] ?>">
                  <input type="hidden" name="origem" value="chefs">
                  <button type="submit" class="btn-mini-delete">Excluir</button>
                </form>
              </div>
            </div>
          </div>
          <img
            src="<?= htmlspecialchars($chef['imagem']) ?>"
            alt="<?= htmlspecialchars($chef['nome']) ?>"
            class="chef-photo"
          >
        </article>
      <?php endforeach; ?>
    </section>
  </main>
</body>
</html>
