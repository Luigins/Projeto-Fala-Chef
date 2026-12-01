# Fala Chef - correções e melhorias

## Correções que impediam o funcionamento
- includes/auth.php e includes/funcoes.php: caminho dos dados corrigido de ../dados/ para ../db/.
- login.php: formulário e redirecionamentos agora apontam para login.php (antes index.php, que não existe).
- perfil.php: link "Sair da conta" agora usa login.php?sair=1; atributo onerror com aspas quebradas removido.
- Imagens: referências .jpg trocadas para .png, que é o formato real dos arquivos.
- conexao.php removido (não era usado e tinha a senha do MySQL no código).

## Segurança
- Senhas com password_hash / password_verify. Senhas antigas em texto puro são convertidas no primeiro login (usuário chef / 123 continua funcionando).
- session_regenerate_id(true) após login e cadastro.
- Upload valida tipo real da imagem (getimagesize), extensão derivada do tipo, tamanho máximo de 2 MB e nome de arquivo único.
- Botões de login social desativados (estavam preenchendo chef/123 automaticamente).
- Mensagem de erro do login não mostra mais a senha de teste.

## Funcionamento e UX
- Padrão PRG (redirecionamento após POST) em postar-receita e gerenciar-chef.
- IDs gerados com max(id)+1, sem repetir após remoções.
- Ingredientes e modo de preparo em textarea.
- Gênero do chef em select; chef escolhido por lista de sugestões na postagem de receitas.
- Impede chef duplicado e cadastro de usuário/e-mail repetido.
- Campos mantêm o valor digitado quando há erro.
- Telas criadas: sobre.php, politica.php e ajuda.php (Fale com a gente), com o texto dos prints.

## Pendências fora do código
- Adicionar a imagem IMG/avatar-perfil.png (o gatinho). Sem ela, o sistema mostra um emoji de gato como reserva.
- logout.php e valida_sessao.php não são mais usados; podem ser removidos.
- Antes de entregar, teste em um servidor com PHP 8+ (ex.: XAMPP): o código foi revisado, mas não executado.

## Rodada de ajustes visuais (v2)
- Login: mascote (IMG/avatar-perfil.png) ao lado do título LOGIN, em 120px. O arquivo foi recortado do print de referência; se tiver a ilustração original em alta resolução, substitua esse arquivo.
- Cabeçalho da home: mais espaço vertical e horizontal, menu com mais respiro e letras mais espaçadas.
- Home: Jacquin em 470px de altura (antes era 315px no máximo, e a imagem não aumentava).
- Faixas quadriculadas (topo, divisor e rodapé): agora vermelho e azul, em duas linhas de quadrados, ocupando a largura inteira da tela.

## Rodada v3
- Home, seção "Receita da semana": a imagem foi trocada pelo player do YouTube (vídeo G_0jdQ-_mXY, começando em 3s), em proporção 16:9 e com largura de 760px. Para trocar o vídeo, altere o código em home.php (parte "youtube.com/embed/").
- Rodapé listrado: as faixas azuis agora cobrem a largura inteira da tela, de uma ponta à outra, em qualquer tamanho de tela.

## Migração para MySQL (v4)
- Novo bd.sql: cria o banco `falachef` com as tabelas `usuarios`, `chefs`, `categorias` e `receitas` (chaves estrangeiras, UNIQUE em usuário, e-mail e nome do chef) e insere os dados que estavam nos JSON.
- conexao.php: conexão PDO (utf8mb4, exceções, prepared statements reais). Aceita variáveis de ambiente DB_HOST, DB_NAME, DB_USER, DB_PASS.
- includes/auth.php: busca, verificação e cadastro de usuários no MySQL (senha com password_hash).
- includes/funcoes.php: funções de chefs, receitas e busca em SQL; upload de imagem mantido (a imagem continua na pasta IMG/ e só o caminho vai para o banco).
- login.php, buscar.php, chefs.php, gerenciar-chef.php, postar-receita.php: passam a ler e gravar no banco. A receita agora guarda `chef_id` (relação com a tabela de chefs) e o usuário que postou; na postagem o chef precisa ser um dos cadastrados.
- Removidos: pasta db/ (JSON), logout.php e valida_sessao.php (não eram usados).
