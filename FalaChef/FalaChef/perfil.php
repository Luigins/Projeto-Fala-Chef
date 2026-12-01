<?php
require_once 'includes/auth.php';
exigirLogin();
$usuario = $_SESSION['usuario'] ?? 'Chef';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Fala Chef - Perfil</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <?php include 'includes/header.php'; ?>
  <div class="checker-top"></div>

  <main class="container">
    <div class="profile-layout">
      <div class="profile-menu">
        <div class="menu-group">
          <h3>Minha conta</h3>
          <a href="perfil.php" class="menu-link">Minha conta</a>
          <a href="postar-receita.php" class="menu-link">Nova postagem</a>
          <a href="gerenciar-chef.php" class="menu-link">Gerenciar chef</a>
          <a href="login.php?sair=1" class="menu-link" style="color: var(--wine); font-weight: 600;">Sair da conta</a>
        </div>

        <div class="menu-group">
          <h3>Ajuda</h3>
          <a href="ajuda.php" class="menu-link">Fale com a gente</a>
        </div>

        <div class="menu-group">
          <h3>Institucional</h3>
          <a href="sobre.php" class="menu-link">Sobre nós</a>
          <a href="politica.php" class="menu-link">Políticas</a>
        </div>

        <div class="brand-logo" style="text-align: left; margin-top: 30px;">
          <span class="top-word">FALA</span>
          <span class="bottom-word">Chef</span>
        </div>
      </div>

      <div class="profile-avatar-box">
        <div class="avatar-circle">
          <img src="IMG/avatar-perfil.png" alt="Avatar de <?= htmlspecialchars($usuario) ?>"
               onerror="this.replaceWith(Object.assign(document.createElement('span'), {textContent: '🐱'}))">
        </div>
        <p style="margin-top:12px; color:var(--wine);"><?= htmlspecialchars($usuario) ?></p>
        <button type="button" class="edit-profile-btn" disabled title="Em breve">Editar perfil</button>
      </div>
    </div>
  </main>
</body>
</html>
