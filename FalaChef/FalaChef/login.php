<?php
require_once 'includes/auth.php';
require_once 'includes/funcoes.php';

if (isset($_GET['sair'])) {
    $_SESSION = [];
    session_destroy();
    header('Location: login.php');
    exit;
}

if (!empty($_SESSION['usuario'])) {
    header('Location: home.php');
    exit;
}

$modo = (($_GET['modo'] ?? 'login') === 'cadastrar') ? 'cadastrar' : 'login';
$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $acao = $_POST['acao'] ?? 'login';
    $loginInput = trim($_POST['usuario'] ?? '');
    $senhaInput = trim($_POST['senha'] ?? '');

    if ($acao === 'cadastrar') {
        $modo = 'cadastrar';
        $emailInput = trim($_POST['email'] ?? '');

        if ($loginInput === '' || $senhaInput === '' || $emailInput === '') {
            $erro = 'Preencha e-mail, nome de usuário e senha.';
        } elseif (!filter_var($emailInput, FILTER_VALIDATE_EMAIL)) {
            $erro = 'Informe um e-mail válido.';
        } elseif (strlen($senhaInput) < 6) {
            $erro = 'A senha precisa ter pelo menos 6 caracteres.';
        } elseif (mb_strlen($loginInput) > 50 || mb_strlen($emailInput) > 120) {
            $erro = 'Usuário (máx. 50) ou e-mail (máx. 120) muito longo.';
        } elseif (usuarioExiste($loginInput, $emailInput)) {
            $erro = 'Nome de usuário ou e-mail já cadastrado.';
        } else {
            try {
                $novoId = criarUsuario($loginInput, $emailInput, $senhaInput);
                session_regenerate_id(true);
                $_SESSION['usuario'] = $loginInput;
                $_SESSION['usuario_id'] = $novoId;
                header('Location: home.php');
                exit;
            } catch (PDOException $e) {
                // 23000 = violação de UNIQUE (cadastro simultâneo do mesmo usuário/e-mail)
                if ($e->getCode() === '23000') {
                    $erro = 'Nome de usuário ou e-mail já cadastrado.';
                } else {
                    error_log('Fala Chef - erro ao cadastrar usuário: ' . $e->getMessage());
                    $erro = 'Não foi possível concluir o cadastro. Tente novamente.';
                }
            }
        }
    } else {
        $u = buscarUsuarioPorLogin($loginInput);

        if ($u && password_verify($senhaInput, $u['senha'])) {
            // Atualiza o hash se o algoritmo padrão do PHP mudou
            if (password_needs_rehash($u['senha'], PASSWORD_DEFAULT)) {
                $st = db()->prepare('UPDATE usuarios SET senha = :s WHERE id = :id');
                $st->execute([':s' => password_hash($senhaInput, PASSWORD_DEFAULT), ':id' => $u['id']]);
            }
            session_regenerate_id(true);
            $_SESSION['usuario'] = $u['usuario'];
            $_SESSION['usuario_id'] = (int)$u['id'];
            header('Location: home.php');
            exit;
        }
        $erro = 'Usuário ou senha inválidos.';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Fala Chef - <?= $modo === 'cadastrar' ? 'Cadastrar' : 'Login' ?></title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <div class="login-page">
    <div class="login-left">
      <div class="login-card">
        <div class="login-header">
          <h1><?= $modo === 'cadastrar' ? 'CADASTRO' : 'LOGIN' ?></h1>
          <img src="IMG/avatar-perfil.png" alt="Gatinho Chef" class="login-cat-avatar"
               onerror="this.style.display='none';">
        </div>

        <?php if ($erro): ?>
          <div class="alert-msg"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>

        <form method="POST" action="login.php<?= $modo === 'cadastrar' ? '?modo=cadastrar' : '' ?>">
          <input type="hidden" name="acao" value="<?= htmlspecialchars($modo) ?>">

          <?php if ($modo === 'cadastrar'): ?>
            <div class="login-input-group">
              <input type="email" name="email" class="login-input" placeholder="E-MAIL" required>
            </div>
            <div class="login-input-group">
              <input type="text" name="usuario" class="login-input" placeholder="NOME DE USUÁRIO" required>
            </div>
          <?php else: ?>
            <div class="login-input-group">
              <input type="text" name="usuario" class="login-input" placeholder="E-MAIL ou NOME DE USUÁRIO" required>
            </div>
          <?php endif; ?>

          <div class="login-input-group">
            <input type="password" name="senha" class="login-input" placeholder="Senha" required>
          </div>

          <button type="submit" class="btn-entrar">
            <?= $modo === 'cadastrar' ? 'CADASTRAR' : 'ENTRAR' ?>
          </button>
        </form>

        <div class="login-switch">
          <a href="login.php?modo=login">Login</a> /
          <a href="login.php?modo=cadastrar">cadastrar</a>
        </div>

        <!-- Login social: ainda não implementado. Botões desativados. -->
        <div class="social-login">
          <button type="button" class="social-btn" title="Em breve" disabled>
            <svg width="20" height="20" viewBox="0 0 48 48">
              <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
              <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/>
              <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/>
              <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
            </svg>
          </button>

          <button type="button" class="social-btn" title="Em breve" disabled style="background-color:#FF5A5F; border-color:#FF5A5F;">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="#FFFFFF">
              <path d="M15.12 5.32H17V2.14A26.11 26.11 0 0 0 14.26 2c-2.72 0-4.58 1.66-4.58 4.7v2.62H6.61v3.56h3.07V22h3.68v-9.12h3.06l.46-3.56h-3.52V7.05c0-1.05.29-1.73 1.76-1.73z"/>
            </svg>
          </button>
        </div>
      </div>
    </div>

    <div class="login-right">
      <span class="vertical-brand">FALACHEF</span>
    </div>
  </div>
</body>
</html>
