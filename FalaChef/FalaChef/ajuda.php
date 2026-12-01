<?php
require_once 'includes/auth.php';
exigirLogin();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Fala Chef - Fale com a gente</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <?php include 'includes/header.php'; ?>
  <div class="checker-top"></div>

  <main class="container legal-page">
    <h1 class="page-title"><span class="line2">Fale com a gente</span></h1>

    <h3>Como podemos ajudá-lo?</h3>
    <p>Selecione um assunto abaixo.</p>

    <details class="ajuda-item">
      <summary>Minha conta (dados e acesso)</summary>
      <p>Para alterar seus dados, entre em <a href="perfil.php">Perfil</a>. Se esqueceu a senha, cadastre uma nova conta com outro nome de usuário, pois a recuperação de senha ainda não está disponível neste ambiente de testes.</p>
    </details>

    <details class="ajuda-item">
      <summary>Postagem de receitas</summary>
      <p>Use a tela <a href="postar-receita.php">Postar</a>. Todos os campos marcados com * são obrigatórios e a imagem deve ser JPG, PNG ou WEBP de até 2 MB.</p>
    </details>

    <details class="ajuda-item">
      <summary>Cadastro de chefs</summary>
      <p>Use a tela <a href="gerenciar-chef.php">Gerenciar chef</a>. Cada chef só pode ser cadastrado uma vez, pelo nome.</p>
    </details>
  </main>

  <div class="checker-bottom"></div>
</body>
</html>
