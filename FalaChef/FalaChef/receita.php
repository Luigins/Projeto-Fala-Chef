<?php
require_once 'includes/auth.php';
exigirLogin();
require_once 'includes/funcoes.php';

garantirReceitasDestaque();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$receita = $id > 0 ? buscarReceitaPorId($id) : null;

if ($receita === null) {
    header('Location: receitas.php');
    exit;
}

$partesTitulo = explode(' ', trim($receita['titulo']), 2);
$tituloLinha1 = $partesTitulo[0];
$tituloLinha2 = $partesTitulo[1] ?? '';

// Monta a lista de ingredientes (suporta itens por linha ou separados por vírgula)
$rawIng = trim((string)$receita['ingredientes']);
if (strpos($rawIng, "\n") !== false) {
    $ingredientesLista = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $rawIng))));
} else {
    $ingredientesLista = array_values(array_filter(array_map('trim', explode(',', $rawIng))));
}

// Monta os passos do modo de preparo
$rawPrep = trim((string)$receita['modo_preparo']);
$passosPreparo = array_values(array_filter(array_map(function ($linha) {
    $linha = trim($linha);
    // Remove numeração manual no início (ex.: "1. ") para não duplicar com a lista <ol>
    return preg_replace('/^\d+\s*[\.\-\)]\s*/', '', $linha);
}, preg_split('/\r\n|\r|\n/', $rawPrep))));
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Fala Chef - <?= htmlspecialchars($receita['titulo']) ?></title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <?php include 'includes/header.php'; ?>
  <div class="checker-top"></div>

  <main class="container receita-detalhe-container">
    <a href="receitas.php" class="btn-voltar" title="Voltar para Receitas" aria-label="Voltar para Receitas">
      <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round">
        <polyline points="15 18 9 12 15 6"></polyline>
      </svg>
    </a>

    <div class="receita-detalhe-grid">
      <section class="receita-detalhe-texto">
        <h1 class="receita-detalhe-titulo">
          <span class="first"><?= htmlspecialchars($tituloLinha1) ?></span>
          <?php if ($tituloLinha2 !== ''): ?>
            <span class="last"><?= htmlspecialchars($tituloLinha2) ?></span>
          <?php endif; ?>
        </h1>

        <p class="receita-detalhe-descricao">
          <?= htmlspecialchars($receita['descricao']) ?>
        </p>

        <div class="receita-bloco">
          <h2 class="receita-secao-titulo">Ingredientes</h2>
          <ul class="receita-lista-ingredientes">
            <?php foreach ($ingredientesLista as $item): ?>
              <?php if (substr($item, -1) === ':'): ?>
                <li class="ingrediente-subtitulo"><?= htmlspecialchars($item) ?></li>
              <?php else: ?>
                <li><?= htmlspecialchars($item) ?></li>
              <?php endif; ?>
            <?php endforeach; ?>
          </ul>
        </div>

        <div class="receita-bloco">
          <h2 class="receita-secao-titulo">Modo de preparo</h2>
          <?php if (count($passosPreparo) > 1): ?>
            <ol class="receita-lista-preparo">
              <?php foreach ($passosPreparo as $passo): ?>
                <li><?= htmlspecialchars($passo) ?></li>
              <?php endforeach; ?>
            </ol>
          <?php else: ?>
            <p class="receita-texto-preparo"><?= nl2br(htmlspecialchars($rawPrep)) ?></p>
          <?php endif; ?>
        </div>
      </section>

      <aside class="receita-detalhe-imagem-col">
        <div class="receita-detalhe-imagem-wrap">
          <img
            src="<?= htmlspecialchars($receita['imagem']) ?>"
            alt="<?= htmlspecialchars($receita['titulo']) ?>"
            class="receita-detalhe-foto"
          >
        </div>
        <div class="receita-detalhe-meta">
          <span>Por <strong><?= htmlspecialchars($receita['chef']) ?></strong></span>
          <span class="meta-sep">•</span>
          <span><?= htmlspecialchars($receita['categoria']) ?></span>
        </div>

        <div class="receita-detalhe-actions">
          <a href="postar-receita.php?editar=<?= (int)$receita['id'] ?>#topo-form" class="btn-card-edit">Editar receita</a>
          <form
            method="POST"
            action="postar-receita.php"
            class="inline-delete-form"
            onsubmit="return confirm('Tem certeza que deseja excluir a receita <?= htmlspecialchars(addslashes($receita['titulo']), ENT_QUOTES) ?>?');"
          >
            <input type="hidden" name="acao" value="excluir">
            <input type="hidden" name="id" value="<?= (int)$receita['id'] ?>">
            <input type="hidden" name="origem" value="receitas">
            <button type="submit" class="btn-card-delete">Excluir receita</button>
          </form>
        </div>
      </aside>
    </div>
  </main>

  <div class="checker-bottom"></div>
</body>
</html>
