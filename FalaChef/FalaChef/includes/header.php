<?php
$paginaAtual = basename($_SERVER['PHP_SELF']);
$usuarioLogado = $_SESSION['usuario'] ?? 'Chef';
?>
<header class="main-header">
  <nav class="nav-group">
    <a href="home.php" class="<?= $paginaAtual === 'home.php' ? 'active' : '' ?>">Início</a>
    <a href="buscar.php" class="<?= $paginaAtual === 'buscar.php' ? 'active' : '' ?>">Buscar</a>
    <a href="receitas.php" class="<?= $paginaAtual === 'receitas.php' ? 'active' : '' ?>">Receitas</a>
  </nav>

  <a href="home.php" class="header-logo">
    <span class="top">FALA</span>
    <span class="bottom">Chef</span>
  </a>

  <nav class="nav-group">
    <a href="chefs.php" class="<?= $paginaAtual === 'chefs.php' ? 'active' : '' ?>">Chefs</a>
    <a href="postar-receita.php" class="<?= $paginaAtual === 'postar-receita.php' ? 'active' : '' ?>">Postar</a>
    <a href="gerenciar-chef.php" class="<?= $paginaAtual === 'gerenciar-chef.php' ? 'active' : '' ?>">Gerenciar</a>
    <a href="perfil.php" class="<?= $paginaAtual === 'perfil.php' ? 'active' : '' ?>">Perfil</a>
    <a href="perfil.php" class="header-avatar" title="<?= htmlspecialchars($usuarioLogado) ?>">
      <img
        src="IMG/avatar-perfil.png"
        alt="Avatar"
        onerror="this.style.display='none'; this.parentElement.innerHTML='🐱';"
      >
    </a>
  </nav>
</header>
