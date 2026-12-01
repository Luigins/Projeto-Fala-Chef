<?php
require_once 'includes/auth.php';
exigirLogin();
require_once 'includes/funcoes.php';

$erro = '';
$valores = ['titulo' => '', 'chef' => '', 'descricao' => '', 'ingredientes' => '', 'modo_preparo' => ''];

$editandoId = isset($_GET['editar']) ? (int)$_GET['editar'] : 0;
$receitaEmEdicao = $editandoId > 0 ? buscarReceitaPorId($editandoId) : null;

if ($editandoId > 0 && $receitaEmEdicao === null) {
    $_SESSION['flash'] = 'Receita não encontrada para edição.';
    header('Location: postar-receita.php');
    exit;
}

if ($receitaEmEdicao !== null) {
    $valores = [
        'titulo'       => $receitaEmEdicao['titulo'],
        'chef'         => $receitaEmEdicao['chef'],
        'descricao'    => $receitaEmEdicao['descricao'],
        'ingredientes' => $receitaEmEdicao['ingredientes'],
        'modo_preparo' => $receitaEmEdicao['modo_preparo'],
    ];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $acao = $_POST['acao'] ?? 'criar';

    if ($acao === 'excluir') {
        $idExcluir = (int)($_POST['id'] ?? 0);
        $origem = $_POST['origem'] ?? 'postar';
        $alvo = $idExcluir > 0 ? buscarReceitaPorId($idExcluir) : null;

        if ($alvo === null) {
            $_SESSION['flash'] = 'Receita não encontrada.';
        } else {
            try {
                excluirReceita($idExcluir);
                $_SESSION['flash'] = 'Receita "' . $alvo['titulo'] . '" excluída com sucesso!';
            } catch (PDOException $e) {
                error_log('Fala Chef - erro ao excluir receita: ' . $e->getMessage());
                $_SESSION['flash'] = 'Não foi possível excluir a receita. Tente novamente.';
            }
        }

        header('Location: ' . ($origem === 'receitas' ? 'receitas.php' : 'postar-receita.php'));
        exit;
    }

    if ($acao === 'editar') {
        $editandoId = (int)($_POST['id'] ?? 0);
        $receitaEmEdicao = $editandoId > 0 ? buscarReceitaPorId($editandoId) : null;

        if ($receitaEmEdicao === null) {
            $_SESSION['flash'] = 'Receita não encontrada para edição.';
            header('Location: postar-receita.php');
            exit;
        }
    }

    foreach ($valores as $campo => $_v) {
        $valores[$campo] = trim($_POST[$campo] ?? '');
    }

    $chefSelecionado = chefPorNome($valores['chef']);
    $categoriaId = categoriaIdPorNome('Postados recentemente');

    if (in_array('', $valores, true)) {
        $erro = 'Preencha todos os campos obrigatórios.';
    } elseif ($chefSelecionado === null) {
        $erro = 'Escolha um chef da lista de chefs cadastrados.';
    } elseif ($acao === 'criar' && $categoriaId === null) {
        $erro = 'Categoria padrão não encontrada. Importe novamente o bd.sql.';
    } elseif (mb_strlen($valores['titulo']) > 120 || mb_strlen($valores['descricao']) > 250) {
        $erro = 'Título (máx. 120) ou descrição (máx. 250) muito longos.';
    } elseif ($acao === 'editar') {
        $temNovoArquivo = isset($_FILES['imagem_receita']) && $_FILES['imagem_receita']['error'] !== UPLOAD_ERR_NO_FILE;
        $novaImagem = null;

        if ($temNovoArquivo) {
            $novaImagem = uploadImagem('imagem_receita', $valores['titulo']);
            if ($novaImagem === '') {
                $erro = 'Envie uma imagem JPG, PNG ou WEBP de até 2 MB.';
            }
        }

        if ($erro === '') {
            try {
                $imagemAntiga = (string)$receitaEmEdicao['imagem'];
                atualizarReceita(
                    $editandoId,
                    $valores['titulo'],
                    (int)$chefSelecionado['id'],
                    $valores['descricao'],
                    $valores['ingredientes'],
                    $valores['modo_preparo'],
                    $novaImagem
                );
                if ($novaImagem !== null && $imagemAntiga !== $novaImagem) {
                    removerImagemSeCustomizada($imagemAntiga);
                }
                $_SESSION['flash'] = 'Receita "' . $valores['titulo'] . '" atualizada com sucesso!';
                header('Location: postar-receita.php');
                exit;
            } catch (PDOException $e) {
                error_log('Fala Chef - erro ao atualizar receita: ' . $e->getMessage());
                $erro = 'Não foi possível atualizar a receita. Tente novamente.';
                if ($novaImagem !== null) {
                    @unlink(__DIR__ . '/' . $novaImagem);
                }
            }
        }
    } else {
        $caminhoImagem = uploadImagem('imagem_receita', $valores['titulo']);

        if ($caminhoImagem === '') {
            $erro = 'Envie uma imagem JPG, PNG ou WEBP de até 2 MB.';
        } else {
            try {
                criarReceita(
                    $valores['titulo'],
                    (int)$chefSelecionado['id'],
                    $categoriaId,
                    isset($_SESSION['usuario_id']) ? (int)$_SESSION['usuario_id'] : null,
                    $valores['descricao'],
                    $valores['ingredientes'],
                    $valores['modo_preparo'],
                    $caminhoImagem
                );

                $_SESSION['flash'] = 'Receita "' . $valores['titulo'] . '" postada com sucesso!';
                header('Location: postar-receita.php');
                exit;
            } catch (PDOException $e) {
                error_log('Fala Chef - erro ao postar receita: ' . $e->getMessage());
                $erro = 'Não foi possível salvar a receita. Tente novamente.';
                @unlink(__DIR__ . '/' . $caminhoImagem);
            }
        }
    }
}

$sucesso = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);

$chefsCadastrados = listarChefs();
$receitasCadastradas = listarTodasReceitas();
$imagemAtualPreview = $receitaEmEdicao !== null ? (string)$receitaEmEdicao['imagem'] : '';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Fala Chef - Poste sua Receita</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <?php include 'includes/header.php'; ?>
  <div class="checker-top"></div>

  <main class="container" id="topo-form">
    <h1 class="page-title">
      <span class="line1" style="font-size: 1.45rem; letter-spacing: 2px;">
        <?= $receitaEmEdicao !== null ? 'EDITE <span class="small-sub">sua</span>' : 'POSTE <span class="small-sub">sua</span>' ?>
      </span>
      <span class="line2">Receita!</span>
    </h1>

    <?php if ($sucesso): ?>
      <div class="alert-success"><?= htmlspecialchars($sucesso) ?></div>
    <?php endif; ?>
    <?php if ($erro): ?>
      <div class="alert-msg"><?= htmlspecialchars($erro) ?></div>
    <?php endif; ?>

    <?php if ($receitaEmEdicao !== null): ?>
      <div class="edit-mode-banner">
        <span>Editando receita: <strong><?= htmlspecialchars($receitaEmEdicao['titulo']) ?></strong></span>
        <a href="postar-receita.php" class="btn-cancelar-edicao">Cancelar edição</a>
      </div>
    <?php endif; ?>

    <form method="POST" action="postar-receita.php<?= $receitaEmEdicao !== null ? '?editar=' . (int)$receitaEmEdicao['id'] : '' ?>" enctype="multipart/form-data" class="form-split">
      <input type="hidden" name="acao" value="<?= $receitaEmEdicao !== null ? 'editar' : 'criar' ?>">
      <?php if ($receitaEmEdicao !== null): ?>
        <input type="hidden" name="id" value="<?= (int)$receitaEmEdicao['id'] ?>">
      <?php endif; ?>

      <div>
        <div class="form-group">
          <label for="titulo">Nome da receita*</label>
          <input type="text" id="titulo" name="titulo" class="form-control" value="<?= htmlspecialchars($valores['titulo']) ?>" maxlength="120" required>
        </div>

        <div class="form-group">
          <label for="chef">Chef*</label>
          <input type="text" id="chef" name="chef" class="form-control" list="listaChefs" value="<?= htmlspecialchars($valores['chef']) ?>" required>
          <datalist id="listaChefs">
            <?php foreach ($chefsCadastrados as $c): ?>
              <option value="<?= htmlspecialchars($c['nome']) ?>">
            <?php endforeach; ?>
          </datalist>
        </div>

        <div class="form-group">
          <label for="descricao">Descrição da receita*</label>
          <input type="text" id="descricao" name="descricao" class="form-control" value="<?= htmlspecialchars($valores['descricao']) ?>" maxlength="250" required>
        </div>

        <div class="form-group">
          <label for="ingredientes">Ingredientes* (um por linha)</label>
          <textarea id="ingredientes" name="ingredientes" class="form-control" rows="5" required><?= htmlspecialchars($valores['ingredientes']) ?></textarea>
        </div>

        <div class="form-group">
          <label for="modo_preparo">Modo de preparo*</label>
          <textarea id="modo_preparo" name="modo_preparo" class="form-control" rows="6" required><?= htmlspecialchars($valores['modo_preparo']) ?></textarea>
        </div>
      </div>

      <div class="upload-area-wrapper">
        <div style="width: 100%;">
          <label style="display:block; font-size:0.78rem; color:var(--text-muted); margin-bottom:5px;">
            Imagem da receita<?= $receitaEmEdicao !== null ? ' (opcional para trocar)' : '*' ?>
          </label>
          <div class="upload-top-row">
            <div class="image-preview-box" onclick="document.getElementById('inputImagemReceita').click()">
              <img
                id="previewReceita"
                src="<?= htmlspecialchars($imagemAtualPreview) ?>"
                alt="Prévia"
                style="<?= $imagemAtualPreview !== '' ? 'display:block; object-fit:contain;' : 'display:none;' ?>"
              >
              <div id="placeholderReceita" style="<?= $imagemAtualPreview !== '' ? 'display:none;' : 'display:block;' ?>">
                JPG / PNG / WEBP<br><br>até 2 MB
              </div>
            </div>

            <div class="image-actions">
              <input type="file" id="inputImagemReceita" name="imagem_receita" accept="image/jpeg,image/png,image/webp" style="display:none;" onchange="mostrarPreview(this, 'previewReceita', 'placeholderReceita')">
              <button type="button" class="btn-outline" onclick="document.getElementById('inputImagemReceita').click()">EDITAR</button>
              <button type="button" class="btn-outline" onclick="limparPreview('inputImagemReceita', 'previewReceita', 'placeholderReceita')">EXCLUIR</button>
            </div>
          </div>
        </div>

        <button type="submit" class="btn-postar">
          <?= $receitaEmEdicao !== null ? 'SALVAR ALTERAÇÕES' : 'POSTAR' ?>
        </button>
      </div>
    </form>

    <!-- Lista de Receitas Cadastradas para Editar ou Excluir -->
    <section class="managed-chefs-section">
      <h2 class="section-subtitle managed-chefs-title">Receitas Cadastradas</h2>

      <?php if (empty($receitasCadastradas)): ?>
        <p style="text-align: center; color: var(--text-muted); font-size: 0.9rem;">
          Nenhuma receita cadastrada no momento.
        </p>
      <?php else: ?>
        <div class="managed-chefs-grid">
          <?php foreach ($receitasCadastradas as $rec): ?>
            <article class="managed-chef-card <?= ($receitaEmEdicao !== null && (int)$receitaEmEdicao['id'] === (int)$rec['id']) ? 'is-editing' : '' ?>">
              <img
                src="<?= htmlspecialchars($rec['imagem']) ?>"
                alt="<?= htmlspecialchars($rec['titulo']) ?>"
                class="managed-chef-thumb managed-receita-thumb"
              >

              <div class="managed-chef-details">
                <h3 class="managed-chef-name"><?= htmlspecialchars($rec['titulo']) ?></h3>
                <div class="managed-chef-meta">
                  Por <?= htmlspecialchars($rec['chef']) ?> • <?= htmlspecialchars($rec['categoria']) ?>
                </div>
                <p class="managed-chef-desc"><?= htmlspecialchars($rec['descricao']) ?></p>

                <div class="managed-chef-actions">
                  <a href="receita.php?id=<?= (int)$rec['id'] ?>" class="btn-mini-edit">Ver</a>
                  <a href="postar-receita.php?editar=<?= (int)$rec['id'] ?>#topo-form" class="btn-card-edit">
                    Editar
                  </a>

                  <form
                    method="POST"
                    action="postar-receita.php"
                    class="inline-delete-form"
                    onsubmit="return confirm('Tem certeza que deseja excluir a receita <?= htmlspecialchars(addslashes($rec['titulo']), ENT_QUOTES) ?>?');"
                  >
                    <input type="hidden" name="acao" value="excluir">
                    <input type="hidden" name="id" value="<?= (int)$rec['id'] ?>">
                    <input type="hidden" name="origem" value="postar">
                    <button type="submit" class="btn-card-delete">Excluir</button>
                  </form>
                </div>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </section>
  </main>

  <div class="checker-bottom"></div>

  <script>
    const imagemOriginalReceita = <?= json_encode($imagemAtualPreview, JSON_UNESCAPED_SLASHES) ?>;

    function mostrarPreview(input, imgId, placeholderId) {
      if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function (e) {
          const img = document.getElementById(imgId);
          img.src = e.target.result;
          img.style.display = 'block';
          document.getElementById(placeholderId).style.display = 'none';
        };
        reader.readAsDataURL(input.files[0]);
      }
    }

    function limparPreview(inputId, imgId, placeholderId) {
      document.getElementById(inputId).value = '';
      const img = document.getElementById(imgId);
      if (imagemOriginalReceita) {
        img.src = imagemOriginalReceita;
        img.style.display = 'block';
        document.getElementById(placeholderId).style.display = 'none';
      } else {
        img.src = '';
        img.style.display = 'none';
        document.getElementById(placeholderId).style.display = 'block';
      }
    }
  </script>
</body>
</html>
