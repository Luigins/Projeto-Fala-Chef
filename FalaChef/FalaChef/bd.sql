-- =====================================================
-- FALA CHEF - Banco de dados MySQL
-- Como usar: importe este arquivo no phpMyAdmin (aba
-- "Importar") ou rode:  mysql -u root -p < bd.sql
-- =====================================================

CREATE DATABASE IF NOT EXISTS falachef
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE falachef;

-- Recria as tabelas do zero (cuidado: apaga os dados existentes)
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS receitas;
DROP TABLE IF EXISTS categorias;
DROP TABLE IF EXISTS chefs;
DROP TABLE IF EXISTS usuarios;
SET FOREIGN_KEY_CHECKS = 1;

-- -----------------------------------------------------
-- Usuários (login e cadastro)
-- -----------------------------------------------------
CREATE TABLE usuarios (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  usuario     VARCHAR(50)  NOT NULL,
  email       VARCHAR(120) NOT NULL,
  senha       VARCHAR(255) NOT NULL,           -- hash gerado por password_hash()
  criado_em   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_usuarios_usuario (usuario),
  UNIQUE KEY uq_usuarios_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- Chefs
-- -----------------------------------------------------
CREATE TABLE chefs (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nome          VARCHAR(80)  NOT NULL,
  primeiro_nome VARCHAR(80)  NOT NULL,
  sobrenome     VARCHAR(80)  NOT NULL DEFAULT '',
  genero        ENUM('Masculino','Feminino','Outro') NOT NULL,
  pais          VARCHAR(60)  NOT NULL,
  descricao     VARCHAR(400) NOT NULL,
  imagem        VARCHAR(255) NOT NULL,
  criado_em     TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_chefs_nome (nome)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- Categorias das receitas
-- -----------------------------------------------------
CREATE TABLE categorias (
  id    INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nome  VARCHAR(50)  NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_categorias_nome (nome)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- Receitas
-- -----------------------------------------------------
CREATE TABLE receitas (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  titulo        VARCHAR(120) NOT NULL,
  chef_id       INT UNSIGNED NOT NULL,
  categoria_id  INT UNSIGNED NOT NULL,
  usuario_id    INT UNSIGNED NULL,               -- quem postou (NULL = receita do sistema)
  descricao     VARCHAR(250) NOT NULL,
  ingredientes  TEXT         NOT NULL,
  modo_preparo  TEXT         NOT NULL,
  imagem        VARCHAR(255) NOT NULL,
  criado_em     TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_receitas_chef (chef_id),
  KEY idx_receitas_categoria (categoria_id),
  KEY idx_receitas_titulo (titulo),
  CONSTRAINT fk_receitas_chef
    FOREIGN KEY (chef_id) REFERENCES chefs (id)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_receitas_categoria
    FOREIGN KEY (categoria_id) REFERENCES categorias (id)
    ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_receitas_usuario
    FOREIGN KEY (usuario_id) REFERENCES usuarios (id)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- DADOS INICIAIS (os mesmos que estavam nos JSON)
-- =====================================================

-- Login padrão: usuário "chef" / senha "123"
INSERT INTO usuarios (id, usuario, email, senha) VALUES
(1, 'chef', 'chef@falachef.com', '$2y$12$tEuM05/71CctVDf5wk7lqOM6HQD6Rfx3A6ixacX.EJP6d3PwuUbh2');

INSERT INTO categorias (id, nome) VALUES
(1, 'Em alta'),
(2, 'Sobremesas'),
(3, 'Salgados'),
(4, 'Rapido'),
(5, 'Premiados'),
(6, 'Postados recentemente'),
(7, 'Ingredientes');

INSERT INTO chefs (id, nome, primeiro_nome, sobrenome, genero, pais, descricao, imagem) VALUES
(1, 'Henrique Fogaça', 'Henrique', 'Fogaça', 'Masculino', 'Brasil',
 'Chef brasileiro conhecido pela gastronomia contemporânea e autoral.', 'IMG/henrique-fogaca.png'),
(2, 'Érick Jacquin', 'Érick', 'Jacquin', 'Masculino', 'França',
 'Chef francês radicado no Brasil, referência na alta gastronomia francesa.', 'IMG/erick-jacquin.png'),
(3, 'Alex Atala', 'Alex', 'Atala', 'Masculino', 'Brasil',
 'Chef renomado pela valorização dos ingredientes nativos brasileiros.', 'IMG/alex-atala.png'),
(4, 'Helena Rizzo', 'Helena', 'Rizzo', 'Feminino', 'Brasil',
 'Chef premiada internacionalmente pela culinária criativa e afetiva.', 'IMG/helena-rizzo.png');

INSERT INTO receitas (id, titulo, chef_id, categoria_id, usuario_id, descricao, ingredientes, modo_preparo, imagem) VALUES
(1, 'Sandwich com maionese Salsaretti', 1, 1, NULL,
 'Sanduíche artesanal preparado pelo Chef Henrique Fogaça.',
 'Pão artesanal, maionese Salsaretti, carne grelhada, queijo, folhas frescas',
 'Grelhe a carne no ponto desejado, monte no pão tostado com maionese Salsaretti e sirva.',
 'IMG/henrique-fogaca.png'),
(2, 'Petit Gâteau Clássico', 2, 2, NULL,
 'Bolinho quente de chocolate com interior cremoso.',
 'Chocolate meio amargo, manteiga, ovos, açúcar, farinha de trigo',
 'Derreta o chocolate com a manteiga, misture os ovos e o açúcar, incorpore a farinha e asse por 8 minutos.',
 'IMG/erick-jacquin.png'),
(3, 'Ovo Benedict', 2, 1, NULL,
 'Os ovos beneditinos são um prato tradicional americano de café da manhã ou brunch, que consiste em duas metades de um muffin inglês, cada uma coberta com bacon canadense, um ovo pochê e molho holandês.',
 '4 ovos grandes\n2 muffins ingleses, cortados ao meio\n4 fatias de bacon canadense ou presunto\n1 colher de sopa de vinagre branco\nPara o molho holandês:\n3 gemas de ovo grandes\n1 colher de sopa de suco de limão fresco\n1/2 xícara de manteiga sem sal, derretida\nPitada de pimenta caiena\nSal a gosto',
 'Prepare o molho holandês: em uma tigela sobre banho-maria em fogo baixo, bata as gemas com o suco de limão até engrossar levemente. Adicione a manteiga derretida em fio, batendo sem parar até formar um creme liso. Tempere com sal e pimenta caiena e mantenha aquecido.\nAqueça uma frigideira, doure as fatias de bacon canadense ou presunto e toste as metades dos muffins ingleses com um pouco de manteiga.\nEm uma panela, leve água para ferver suavemente em fogo baixo e adicione o vinagre branco. Quebre cada ovo em uma xícara e deslize com cuidado na água. Cozinhe por cerca de 3 minutos, até a clara firmar e a gema ficar cremosa. Retire com uma escumadeira.\nMonte o prato colocando o bacon sobre os muffins tostados, acomode o ovo pochê por cima e finalize generosamente com o molho holandês.',
 'IMG/ovo-benedict.png'),
(4, 'Bife Wellington', 2, 5, NULL,
 'Um clássico da alta gastronomia britânica preparado com filé mignon selado, envolvido em duxelles de cogumelos, presunto cru e assado em uma crosta dourada de massa folhada.',
 '1 peça de filé mignon limpa (cerca de 800 g)\n1 rolo de massa folhada pronta\n400 g de cogumelos Paris frescos bem picados\n8 fatias de presunto de Parma\n2 colheres de sopa de mostarda Dijon\n2 dentes de alho picados\n2 colheres de sopa de manteiga e azeite\n1 gema batida para pincelar\nSal e pimenta-do-reino a gosto',
 'Tempere o filé mignon com sal e pimenta-do-reino. Sele toda a superfície em frigideira bem quente com azeite por cerca de 2 minutos de cada lado. Retire, pincele com a mostarda Dijon e deixe esfriar.\nPrepare a duxelles: refogue os cogumelos picados com alho e manteiga em fogo médio-alto até secar completamente toda a água. Tempere e deixe esfriar.\nSobre plástico-filme, disponha as fatias de presunto de Parma levemente sobrepostas, espalhe a pasta de cogumelos por cima e acomode o filé mignon. Enrole bem firme em formato de cilindro e leve à geladeira por 20 minutos.\nAbra a massa folhada, retire o plástico-filme da carne e envolva-a completamente com a massa, selando bem as bordas. Pincele com a gema batida, faça riscos suaves com as costas de uma faca e asse em forno pré-aquecido a 200 °C por 30 a 35 minutos até dourar. Deixe descansar 10 minutos antes de fatiar.',
 'IMG/bife-wellington.png');
