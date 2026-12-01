<?php
require_once 'includes/auth.php';
exigirLogin();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Fala Chef - Página Principal</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <?php include 'includes/header.php'; ?>

  <!-- Banner Principal (Érick Jacquin) -->
  <section class="hero-banner">
    <div class="hero-text">
      <h1 class="hero-title">
        <span class="l1">GERENCIE</span>
        <span class="l2"><span class="sub">seu</span>Chef!</span>
      </h1>
      <a href="gerenciar-chef.php" class="btn-comece">COMECE AQUI!</a>
    </div>

    <div class="hero-image-wrap">
      <img
        src="IMG/jacquin_colher.png"
        alt="Chef Érick Jacquin"
      >
    </div>
  </section>

  <!-- Faixa Xadrez -->
  <div class="checker-divider"></div>

  <!-- Seção Receita da Semana -->
  <section class="weekly-section">
    <h2 class="weekly-title">
      <span class="l1">RECEITA</span>
      <span class="l2"><span class="sub">da</span>Semana</span>
    </h2>

    <p class="weekly-recipe-name">Sandwich com maionese Salsaretti</p>

    <div class="weekly-card">
      <div class="weekly-video">
        <iframe
          src="https://www.youtube.com/embed/G_0jdQ-_mXY?start=3&rel=0"
          title="Sandwich com maionese Salsaretti - Henrique Fogaça"
          frameborder="0"
          allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
          referrerpolicy="strict-origin-when-cross-origin"
          allowfullscreen>
        </iframe>
      </div>
    </div>

    <a href="buscar.php?q=Sandwich" class="btn-acessar-receita">ACESSAR RECEITA</a>
  </section>

  <!-- Rodapé Listrado -->
  <footer class="striped-footer">
    <div class="header-logo">
      <span class="top">FALA</span>
      <span class="bottom">Chef</span>
    </div>
  </footer>
</body>
</html>
