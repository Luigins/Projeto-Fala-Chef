<?php
require_once 'includes/auth.php';
exigirLogin();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Fala Chef - Política do app</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <?php include 'includes/header.php'; ?>
  <div class="checker-top"></div>

  <main class="container legal-page">
    <h1 class="page-title"><span class="line2">Política do app</span></h1>

    <h3>1. Caráter educacional e isenção de responsabilidade</h3>
    <p>O Fala Chef é uma aplicação web desenvolvida exclusivamente para fins educacionais, como Trabalho Final do Semestre (TCC). A plataforma não possui fins comerciais. Nomes, fotografias de chefs renomados e eventuais menções a marcas ou receitas pré-cadastradas no sistema são utilizados apenas de forma ilustrativa, para demonstrar as funcionalidades de busca, catálogo e exibição de conteúdo.</p>

    <h3>2. Coleta e armazenamento de dados</h3>
    <p>Para simular o funcionamento completo de uma rede gastronômica, o sistema realiza o cadastro básico de usuários (nome de usuário, e-mail e senha), além de registrar receitas, perfis de chefs e imagens enviadas pelos próprios usuários.</p>
    <ul>
      <li>Todas as informações são armazenadas localmente, na estrutura de arquivos do projeto, apenas para testes e apresentação acadêmica.</li>
      <li>Recomendação de segurança: por se tratar de um ambiente de aprendizado e demonstração, recomenda-se que os usuários não utilizem senhas reais de outros serviços nem insiram dados pessoais sensíveis ao criar uma conta.</li>
    </ul>

    <h3>3. Uso de sessões</h3>
    <p>O site utiliza recursos de sessão no servidor para manter o usuário autenticado durante a navegação entre as telas (Início, Buscar, Chefs, Postar, Gerenciar e Perfil), encerrando o acesso assim que o usuário clica em "Sair da conta".</p>

    <h3>4. Conteúdo publicado pelos usuários</h3>
    <p>Ao utilizar as ferramentas de postagem de receitas ou cadastro de chefs, o usuário compromete-se a inserir apenas conteúdos adequados ao contexto gastronômico e educacional da plataforma, respeitando direitos autorais de textos e imagens enviadas.</p>

    <h3>Versão curta</h3>
    <p>O Fala Chef é um projeto acadêmico (TCC) sem fins lucrativos, criado exclusivamente para prática e demonstração de desenvolvimento web. Os dados de cadastro (usuário, e-mail e senha), sessões de acesso e conteúdos enviados (receitas, perfis de chefs e imagens) são utilizados apenas para o funcionamento técnico da aplicação em ambiente de teste. Por ser um projeto educacional, recomendamos não utilizar senhas pessoais reais, e destacamos que imagens e nomes de chefs exibidos na demonstração têm caráter meramente ilustrativo.</p>
  </main>

  <div class="checker-bottom"></div>
</body>
</html>
