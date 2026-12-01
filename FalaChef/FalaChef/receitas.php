<?php
require_once 'includes/auth.php';
exigirLogin();
require_once 'includes/funcoes.php';

$buscaReceita = trim($_GET['receita'] ?? '');
$receitas = listarReceitasPagina($buscaReceita);

$sucesso = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Fala Chef - Escolha sua Receita</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <?php include 'includes/header.php'; ?>
  <div class="checker-top"></div>

  <main class="container receitas-container">
    <a href="javascript:history.back()" class="btn-voltar" title="Voltar" aria-label="Voltar">
      <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round">
        <polyline points="15 18 9 12 15 6"></polyline>
      </svg>
    </a>

    <h1 class="page-title receitas-title">
      <span class="line1">Escolha</span>
      <span class="line2"><span class="small-sub">sua</span>Receita</span>
    </h1>

    <?php if ($sucesso): ?>
      <div class="alert-success"><?= htmlspecialchars($sucesso) ?></div>
    <?php endif; ?>

    <form class="receitas-search-form" method="GET" action="receitas.php">
      <input
        type="text"
        name="receita"
        class="receitas-search-input"
        placeholder="Nome da Receita"
        value="<?= htmlspecialchars($buscaReceita) ?>"
      >
      <button type="submit" class="receitas-search-btn" title="Buscar Receita">
        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
          <circle cx="11" cy="11" r="8"></circle>
          <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
        </svg>
      </button>
    </form>

    <h2 class="section-subtitle receitas-subtitle">Mais<br>Buscados</h2>

    <?php if (empty($receitas)): ?>
      <p style="text-align: center; color: var(--text-muted); margin-top: 20px;">
        Nenhuma receita encontrada<?= $buscaReceita !== '' ? ' para "' . htmlspecialchars($buscaReceita) . '"' : '' ?>.
      </p>
    <?php else: ?>
      <section class="receitas-grid">
        <?php foreach ($receitas as $receita): ?>
          <?php
            $partes = explode(' ', trim($receita['titulo']), 2);
            $primeiraLinha = $partes[0];
            $segundaLinha = $partes[1] ?? '';
          ?>
          <article class="receita-card">
            <div class="receita-info">
              <div class="receita-name">
                <span class="first"><?= htmlspecialchars($primeiraLinha) ?></span>
                <?php if ($segundaLinha !== ''): ?>
                  <span class="last"><?= htmlspecialchars($segundaLinha) ?></span>
                <?php endif; ?>
              </div>

              <div class="receita-card-actions">
                <a href="receita.php?id=<?= (int)$receita['id'] ?>" class="btn-receita-saiba">SAIBA MAIS</a>

                <div class="receita-crud-links">
                  <a href="postar-receita.php?editar=<?= (int)$receita['id'] ?>#topo-form" class="btn-mini-edit">Editar</a>
                  <form
                    method="POST"
                    action="postar-receita.php"
                    class="inline-delete-form"
                    onsubmit="return confirm('Tem certeza que deseja excluir a receita <?= htmlspecialchars(addslashes($receita['titulo']), ENT_QUOTES) ?>?');"
                  >
                    <input type="hidden" name="acao" value="excluir">
                    <input type="hidden" name="id" value="<?= (int)$receita['id'] ?>">
                    <input type="hidden" name="origem" value="receitas">
                    <button type="submit" class="btn-mini-delete">Excluir</button>
                  </form>
                </div>
              </div>
            </div>
            <img
              src="<?= htmlspecialchars($receita['imagem']) ?>"
              alt="<?= htmlspecialchars($receita['titulo']) ?>"
              class="receita-photo"
            >
          </article>
        <?php endforeach; ?>
      </section>
    <?php endif; ?>
  </main>
</body>
</html>
