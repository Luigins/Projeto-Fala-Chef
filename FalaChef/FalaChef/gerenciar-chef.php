<?php
require_once 'includes/auth.php';
exigirLogin();
require_once 'includes/funcoes.php';

$erro = '';
$generosPermitidos = ['Masculino', 'Feminino', 'Outro'];
$valores = ['nome' => '', 'genero' => '', 'pais' => '', 'descricao' => ''];

$editandoId = isset($_GET['editar']) ? (int)$_GET['editar'] : 0;
$chefEmEdicao = $editandoId > 0 ? chefPorId($editandoId) : null;

if ($editandoId > 0 && $chefEmEdicao === null) {
    $_SESSION['flash'] = 'Chef não encontrado para edição.';
    header('Location: gerenciar-chef.php');
    exit;
}

if ($chefEmEdicao !== null) {
    $valores = [
        'nome'      => $chefEmEdicao['nome'],
        'genero'    => $chefEmEdicao['genero'],
        'pais'      => $chefEmEdicao['pais'],
        'descricao' => $chefEmEdicao['descricao'],
    ];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $acao = $_POST['acao'] ?? 'criar';

    if ($acao === 'excluir') {
        $idExcluir = (int)($_POST['id'] ?? 0);
        $origem = $_POST['origem'] ?? 'gerenciar';
        $alvo = $idExcluir > 0 ? chefPorId($idExcluir) : null;

        if ($alvo === null) {
            $_SESSION['flash'] = 'Chef não encontrado.';
        } else {
            try {
                excluirChef($idExcluir);
                $_SESSION['flash'] = 'Chef "' . $alvo['nome'] . '" excluído com sucesso!';
            } catch (PDOException $e) {
                error_log('Fala Chef - erro ao excluir chef: ' . $e->getMessage());
                $_SESSION['flash'] = 'Não foi possível excluir o chef. Tente novamente.';
            }
        }

        header('Location: ' . ($origem === 'chefs' ? 'chefs.php' : 'gerenciar-chef.php'));
        exit;
    }

    if ($acao === 'editar') {
        $editandoId = (int)($_POST['id'] ?? 0);
        $chefEmEdicao = $editandoId > 0 ? chefPorId($editandoId) : null;

        if ($chefEmEdicao === null) {
            $_SESSION['flash'] = 'Chef não encontrado para edição.';
            header('Location: gerenciar-chef.php');
            exit;
        }
    }

    foreach ($valores as $campo => $_v) {
        $valores[$campo] = trim($_POST[$campo] ?? '');
    }

    if (in_array('', $valores, true)) {
        $erro = 'Preencha todos os campos obrigatórios.';
    } elseif (!in_array($valores['genero'], $generosPermitidos, true)) {
        $erro = 'Selecione um gênero válido.';
    } elseif (mb_strlen($valores['nome']) > 80 || mb_strlen($valores['pais']) > 60 || mb_strlen($valores['descricao']) > 400) {
        $erro = 'Algum campo ultrapassou o tamanho máximo permitido.';
    } elseif (chefNomeEmUso($valores['nome'], $acao === 'editar' ? $editandoId : null)) {
        $erro = 'Já existe um chef cadastrado com esse nome.';
    } elseif ($acao === 'editar') {
        $temNovoArquivo = isset($_FILES['imagem_chef']) && $_FILES['imagem_chef']['error'] !== UPLOAD_ERR_NO_FILE;
        $novaImagem = null;

        if ($temNovoArquivo) {
            $novaImagem = uploadImagem('imagem_chef', $valores['nome']);
            if ($novaImagem === '') {
                $erro = 'Envie uma imagem JPG, PNG ou WEBP de até 2 MB.';
            }
        }

        if ($erro === '') {
            try {
                $imagemAntiga = (string)$chefEmEdicao['imagem'];
                atualizarChef($editandoId, $valores['nome'], $valores['genero'], $valores['pais'], $valores['descricao'], $novaImagem);
                if ($novaImagem !== null && $imagemAntiga !== $novaImagem) {
                    removerImagemChefSeCustomizada($imagemAntiga);
                }
                $_SESSION['flash'] = 'Chef "' . $valores['nome'] . '" atualizado com sucesso!';
                header('Location: gerenciar-chef.php');
                exit;
            } catch (PDOException $e) {
                if ($e->getCode() === '23000') {
                    $erro = 'Já existe um chef cadastrado com esse nome.';
                } else {
                    error_log('Fala Chef - erro ao atualizar chef: ' . $e->getMessage());
                    $erro = 'Não foi possível atualizar o chef. Tente novamente.';
                }
                if ($novaImagem !== null) {
                    @unlink(__DIR__ . '/' . $novaImagem);
                }
            }
        }
    } else {
        $caminhoImagem = uploadImagem('imagem_chef', $valores['nome']);

        if ($caminhoImagem === '') {
            $erro = 'Envie uma imagem JPG, PNG ou WEBP de até 2 MB.';
        } else {
            try {
                criarChef($valores['nome'], $valores['genero'], $valores['pais'], $valores['descricao'], $caminhoImagem);
                $_SESSION['flash'] = 'Chef "' . $valores['nome'] . '" cadastrado com sucesso!';
                header('Location: gerenciar-chef.php');
                exit;
            } catch (PDOException $e) {
                if ($e->getCode() === '23000') {
                    $erro = 'Já existe um chef cadastrado com esse nome.';
                } else {
                    error_log('Fala Chef - erro ao cadastrar chef: ' . $e->getMessage());
                    $erro = 'Não foi possível salvar o chef. Tente novamente.';
                }
                @unlink(__DIR__ . '/' . $caminhoImagem);
            }
        }
    }
}

$sucesso = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);
$chefsCadastrados = listarChefs();
$imagemAtualPreview = $chefEmEdicao !== null ? (string)$chefEmEdicao['imagem'] : '';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Fala Chef - Gerencie seu Chef</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <?php include 'includes/header.php'; ?>
  <div class="checker-top"></div>

  <main class="container" id="topo-form">
    <h1 class="page-title">
      <span class="line1" style="font-size: 1.45rem; letter-spacing: 2px;">GERENCIE <span class="small-sub">seu</span></span>
      <span class="line2">Chef!</span>
    </h1>

    <?php if ($sucesso): ?>
      <div class="alert-success"><?= htmlspecialchars($sucesso) ?></div>
    <?php endif; ?>
    <?php if ($erro): ?>
      <div class="alert-msg"><?= htmlspecialchars($erro) ?></div>
    <?php endif; ?>

    <?php if ($chefEmEdicao !== null): ?>
      <div class="edit-mode-banner">
        <span>Editando chef: <strong><?= htmlspecialchars($chefEmEdicao['nome']) ?></strong></span>
        <a href="gerenciar-chef.php" class="btn-cancelar-edicao">Cancelar edição</a>
      </div>
    <?php endif; ?>

    <form method="POST" action="gerenciar-chef.php<?= $chefEmEdicao !== null ? '?editar=' . (int)$chefEmEdicao['id'] : '' ?>" enctype="multipart/form-data" class="form-split">
      <input type="hidden" name="acao" value="<?= $chefEmEdicao !== null ? 'editar' : 'criar' ?>">
      <?php if ($chefEmEdicao !== null): ?>
        <input type="hidden" name="id" value="<?= (int)$chefEmEdicao['id'] ?>">
      <?php endif; ?>

      <div>
        <div class="form-group">
          <label for="nome">Nome do chef*</label>
          <input type="text" id="nome" name="nome" class="form-control" value="<?= htmlspecialchars($valores['nome']) ?>" maxlength="80" required>
        </div>

        <div class="form-group">
          <label for="genero">Gênero*</label>
          <select id="genero" name="genero" class="form-control" required>
            <option value="">Selecione</option>
            <?php foreach ($generosPermitidos as $g): ?>
              <option value="<?= $g ?>" <?= $valores['genero'] === $g ? 'selected' : '' ?>><?= $g ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="form-group">
          <label for="pais">País do chef*</label>
          <input type="text" id="pais" name="pais" class="form-control" value="<?= htmlspecialchars($valores['pais']) ?>" maxlength="60" required>
        </div>

        <div class="form-group">
          <label for="descricao">Descrição do chef*</label>
          <textarea id="descricao" name="descricao" class="form-control" rows="4" maxlength="400" required><?= htmlspecialchars($valores['descricao']) ?></textarea>
        </div>
      </div>

      <div class="upload-area-wrapper">
        <div style="width: 100%;">
          <label style="display:block; font-size:0.78rem; color:var(--text-muted); margin-bottom:5px;">
            Imagem do chef<?= $chefEmEdicao !== null ? ' (opcional para trocar)' : '*' ?>
          </label>
          <div class="upload-top-row">
            <div class="image-preview-box" onclick="document.getElementById('inputImagemChef').click()">
              <img
                id="previewChef"
                src="<?= htmlspecialchars($imagemAtualPreview) ?>"
                alt="Prévia"
                style="<?= $imagemAtualPreview !== '' ? 'display:block;' : 'display:none;' ?>"
              >
              <div id="placeholderChef" style="<?= $imagemAtualPreview !== '' ? 'display:none;' : 'display:block;' ?>">
                JPG / PNG / WEBP<br><br>até 2 MB
              </div>
            </div>

            <div class="image-actions">
              <input type="file" id="inputImagemChef" name="imagem_chef" accept="image/jpeg,image/png,image/webp" style="display:none;" onchange="mostrarPreview(this, 'previewChef', 'placeholderChef')">
              <button type="button" class="btn-outline" onclick="document.getElementById('inputImagemChef').click()">EDITAR</button>
              <button type="button" class="btn-outline" onclick="limparPreview('inputImagemChef', 'previewChef', 'placeholderChef')">EXCLUIR</button>
            </div>
          </div>
        </div>

        <button type="submit" class="btn-postar">
          <?= $chefEmEdicao !== null ? 'SALVAR ALTERAÇÕES' : 'POSTAR' ?>
        </button>
      </div>
    </form>

    <!-- Lista de Chefs Cadastrados para Editar ou Excluir -->
    <section class="managed-chefs-section">
      <h2 class="section-subtitle managed-chefs-title">Chefs Cadastrados</h2>

      <?php if (empty($chefsCadastrados)): ?>
        <p style="text-align: center; color: var(--text-muted); font-size: 0.9rem;">
          Nenhum chef cadastrado no momento.
        </p>
      <?php else: ?>
        <div class="managed-chefs-grid">
          <?php foreach ($chefsCadastrados as $c): ?>
            <article class="managed-chef-card <?= ($chefEmEdicao !== null && (int)$chefEmEdicao['id'] === (int)$c['id']) ? 'is-editing' : '' ?>">
              <img
                src="<?= htmlspecialchars($c['imagem']) ?>"
                alt="<?= htmlspecialchars($c['nome']) ?>"
                class="managed-chef-thumb"
              >

              <div class="managed-chef-details">
                <h3 class="managed-chef-name"><?= htmlspecialchars($c['nome']) ?></h3>
                <div class="managed-chef-meta">
                  <?= htmlspecialchars($c['pais']) ?> • <?= htmlspecialchars($c['genero']) ?>
                </div>
                <p class="managed-chef-desc"><?= htmlspecialchars($c['descricao']) ?></p>

                <div class="managed-chef-actions">
                  <a href="gerenciar-chef.php?editar=<?= (int)$c['id'] ?>#topo-form" class="btn-card-edit">
                    Editar
                  </a>

                  <form
                    method="POST"
                    action="gerenciar-chef.php"
                    class="inline-delete-form"
                    onsubmit="return confirm('Tem certeza que deseja excluir o chef <?= htmlspecialchars(addslashes($c['nome']), ENT_QUOTES) ?>? As receitas vinculadas a ele também serão excluídas.');"
                  >
                    <input type="hidden" name="acao" value="excluir">
                    <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                    <input type="hidden" name="origem" value="gerenciar">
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
    const imagemOriginal = <?= json_encode($imagemAtualPreview, JSON_UNESCAPED_SLASHES) ?>;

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
      if (imagemOriginal) {
        img.src = imagemOriginal;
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
