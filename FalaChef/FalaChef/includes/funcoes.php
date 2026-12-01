<?php
require_once __DIR__ . '/../conexao.php';

define('PASTA_IMG', __DIR__ . '/../IMG/');

// Monta o termo do LIKE escapando % e _ digitados pelo usuário
function termoLike(string $texto): string {
    return '%' . addcslashes($texto, '%_\\') . '%';
}

/* ---------------------- CHEFS ---------------------- */

function listarChefs(string $filtroNome = ''): array {
    if ($filtroNome === '') {
        return db()->query('SELECT * FROM chefs ORDER BY id')->fetchAll();
    }
    $st = db()->prepare('SELECT * FROM chefs WHERE nome LIKE :n ORDER BY id');
    $st->execute([':n' => termoLike($filtroNome)]);
    return $st->fetchAll();
}

function chefPorId(int $id): ?array {
    $st = db()->prepare('SELECT * FROM chefs WHERE id = :id LIMIT 1');
    $st->execute([':id' => $id]);
    return $st->fetch() ?: null;
}

function chefPorNome(string $nome): ?array {
    $st = db()->prepare('SELECT * FROM chefs WHERE nome = :n LIMIT 1');
    $st->execute([':n' => $nome]);
    return $st->fetch() ?: null;
}

function chefNomeEmUso(string $nome, ?int $ignorarId = null): bool {
    if ($ignorarId === null) {
        $st = db()->prepare('SELECT 1 FROM chefs WHERE nome = :n LIMIT 1');
        $st->execute([':n' => $nome]);
    } else {
        $st = db()->prepare('SELECT 1 FROM chefs WHERE nome = :n AND id <> :id LIMIT 1');
        $st->execute([':n' => $nome, ':id' => $ignorarId]);
    }
    return (bool)$st->fetchColumn();
}

function criarChef(string $nome, string $genero, string $pais, string $descricao, string $imagem): int {
    $partes = explode(' ', $nome, 2);
    $st = db()->prepare(
        'INSERT INTO chefs (nome, primeiro_nome, sobrenome, genero, pais, descricao, imagem)
         VALUES (:nome, :pn, :sn, :g, :p, :d, :i)'
    );
    $st->execute([
        ':nome' => $nome,
        ':pn'   => $partes[0],
        ':sn'   => $partes[1] ?? '',
        ':g'    => $genero,
        ':p'    => $pais,
        ':d'    => $descricao,
        ':i'    => $imagem,
    ]);
    return (int)db()->lastInsertId();
}

function atualizarChef(int $id, string $nome, string $genero, string $pais, string $descricao, ?string $novaImagem = null): void {
    $partes = explode(' ', $nome, 2);
    if ($novaImagem !== null) {
        $st = db()->prepare(
            'UPDATE chefs
             SET nome = :nome, primeiro_nome = :pn, sobrenome = :sn,
                 genero = :g, pais = :p, descricao = :d, imagem = :i
             WHERE id = :id'
        );
        $st->execute([
            ':nome' => $nome,
            ':pn'   => $partes[0],
            ':sn'   => $partes[1] ?? '',
            ':g'    => $genero,
            ':p'    => $pais,
            ':d'    => $descricao,
            ':i'    => $novaImagem,
            ':id'   => $id,
        ]);
    } else {
        $st = db()->prepare(
            'UPDATE chefs
             SET nome = :nome, primeiro_nome = :pn, sobrenome = :sn,
                 genero = :g, pais = :p, descricao = :d
             WHERE id = :id'
        );
        $st->execute([
            ':nome' => $nome,
            ':pn'   => $partes[0],
            ':sn'   => $partes[1] ?? '',
            ':g'    => $genero,
            ':p'    => $pais,
            ':d'    => $descricao,
            ':id'   => $id,
        ]);
    }
}

function removerImagemSeCustomizada(string $caminhoRelativo): void {
    $padroes = [
        'IMG/henrique-fogaca.png',
        'IMG/erick-jacquin.png',
        'IMG/alex-atala.png',
        'IMG/helena-rizzo.png',
        'IMG/ovo-benedict.png',
        'IMG/bife-wellington.png',
        'IMG/jacquin_colher.png',
        'IMG/avatar-perfil.png',
    ];
    if ($caminhoRelativo === '' || in_array($caminhoRelativo, $padroes, true)) {
        return;
    }
    $stChef = db()->prepare('SELECT COUNT(*) FROM chefs WHERE imagem = :img');
    $stChef->execute([':img' => $caminhoRelativo]);
    if ((int)$stChef->fetchColumn() > 0) {
        return;
    }
    $stRec = db()->prepare('SELECT COUNT(*) FROM receitas WHERE imagem = :img');
    $stRec->execute([':img' => $caminhoRelativo]);
    if ((int)$stRec->fetchColumn() > 0) {
        return;
    }
    $arquivoFisico = __DIR__ . '/../' . ltrim($caminhoRelativo, '/');
    if (is_file($arquivoFisico)) {
        @unlink($arquivoFisico);
    }
}

function removerImagemChefSeCustomizada(string $caminhoRelativo): void {
    removerImagemSeCustomizada($caminhoRelativo);
}

function excluirChef(int $id): bool {
    $chef = chefPorId($id);
    if ($chef === null) {
        return false;
    }
    $st = db()->prepare('DELETE FROM chefs WHERE id = :id');
    $st->execute([':id' => $id]);
    removerImagemChefSeCustomizada((string)$chef['imagem']);
    return true;
}

/* --------------------- RECEITAS --------------------- */

function categoriaIdPorNome(string $nome): ?int {
    $st = db()->prepare('SELECT id FROM categorias WHERE nome = :n LIMIT 1');
    $st->execute([':n' => $nome]);
    $id = $st->fetchColumn();
    return $id === false ? null : (int)$id;
}

// Busca por texto (título, ingredientes ou nome do chef) e/ou categoria
function buscarReceitas(string $busca = '', string $categoria = ''): array {
    $sql = 'SELECT r.id, r.titulo, r.descricao, r.ingredientes, r.modo_preparo, r.imagem,
                   c.nome AS chef, cat.nome AS categoria
            FROM receitas r
            JOIN chefs c ON c.id = r.chef_id
            JOIN categorias cat ON cat.id = r.categoria_id
            WHERE 1=1';
    $params = [];

    if ($busca !== '') {
        $sql .= ' AND (r.titulo LIKE :b1 OR r.ingredientes LIKE :b2 OR c.nome LIKE :b3)';
        $like = termoLike($busca);
        $params[':b1'] = $like;
        $params[':b2'] = $like;
        $params[':b3'] = $like;
    }
    if ($categoria !== '') {
        $sql .= ' AND cat.nome LIKE :cat';
        $params[':cat'] = termoLike($categoria);
    }
    $sql .= ' ORDER BY r.criado_em DESC, r.id DESC';

    $st = db()->prepare($sql);
    $st->execute($params);
    return $st->fetchAll();
}

function listarTodasReceitas(): array {
    garantirReceitasDestaque();
    $sql = 'SELECT r.id, r.titulo, r.chef_id, r.categoria_id, r.descricao, r.ingredientes, r.modo_preparo, r.imagem,
                   c.nome AS chef, cat.nome AS categoria
            FROM receitas r
            JOIN chefs c ON c.id = r.chef_id
            JOIN categorias cat ON cat.id = r.categoria_id
            ORDER BY r.id DESC';
    return db()->query($sql)->fetchAll();
}

function criarReceita(string $titulo, int $chefId, int $categoriaId, ?int $usuarioId,
                      string $descricao, string $ingredientes, string $modoPreparo, string $imagem): int {
    $st = db()->prepare(
        'INSERT INTO receitas (titulo, chef_id, categoria_id, usuario_id, descricao, ingredientes, modo_preparo, imagem)
         VALUES (:t, :ch, :cat, :u, :d, :i, :m, :img)'
    );
    $st->execute([
        ':t'   => $titulo,
        ':ch'  => $chefId,
        ':cat' => $categoriaId,
        ':u'   => $usuarioId,
        ':d'   => $descricao,
        ':i'   => $ingredientes,
        ':m'   => $modoPreparo,
        ':img' => $imagem,
    ]);
    return (int)db()->lastInsertId();
}

function atualizarReceita(int $id, string $titulo, int $chefId, string $descricao,
                          string $ingredientes, string $modoPreparo, ?string $novaImagem = null): void {
    if ($novaImagem !== null) {
        $st = db()->prepare(
            'UPDATE receitas
             SET titulo = :t, chef_id = :ch, descricao = :d,
                 ingredientes = :i, modo_preparo = :m, imagem = :img
             WHERE id = :id'
        );
        $st->execute([
            ':t'   => $titulo,
            ':ch'  => $chefId,
            ':d'   => $descricao,
            ':i'   => $ingredientes,
            ':m'   => $modoPreparo,
            ':img' => $novaImagem,
            ':id'  => $id,
        ]);
    } else {
        $st = db()->prepare(
            'UPDATE receitas
             SET titulo = :t, chef_id = :ch, descricao = :d,
                 ingredientes = :i, modo_preparo = :m
             WHERE id = :id'
        );
        $st->execute([
            ':t'  => $titulo,
            ':ch' => $chefId,
            ':d'  => $descricao,
            ':i'  => $ingredientes,
            ':m'  => $modoPreparo,
            ':id' => $id,
        ]);
    }
}

function excluirReceita(int $id): bool {
    $receita = buscarReceitaPorId($id);
    if ($receita === null) {
        return false;
    }
    $st = db()->prepare('DELETE FROM receitas WHERE id = :id');
    $st->execute([':id' => $id]);

    if (session_status() === PHP_SESSION_ACTIVE) {
        $_SESSION['receitas_excluidas'] = $_SESSION['receitas_excluidas'] ?? [];
        $_SESSION['receitas_excluidas'][] = $receita['titulo'];
    }

    removerImagemSeCustomizada((string)$receita['imagem']);
    return true;
}

// Busca uma única receita pelo ID com nome do chef e da categoria
function buscarReceitaPorId(int $id): ?array {
    $st = db()->prepare(
        'SELECT r.id, r.titulo, r.chef_id, r.categoria_id, r.descricao, r.ingredientes, r.modo_preparo, r.imagem,
                c.nome AS chef, cat.nome AS categoria
         FROM receitas r
         JOIN chefs c ON c.id = r.chef_id
         JOIN categorias cat ON cat.id = r.categoria_id
         WHERE r.id = :id
         LIMIT 1'
    );
    $st->execute([':id' => $id]);
    return $st->fetch() ?: null;
}

// Garante que Ovo Benedict e Bife Wellington estejam cadastrados no banco com dados completos
function garantirReceitasDestaque(): void {
    $excluidas = (session_status() === PHP_SESSION_ACTIVE && isset($_SESSION['receitas_excluidas']))
        ? (array)$_SESSION['receitas_excluidas']
        : [];

    $destaques = [
        [
            'titulo'       => 'Ovo Benedict',
            'descricao'    => 'Os ovos beneditinos são um prato tradicional americano de café da manhã ou brunch, que consiste em duas metades de um muffin inglês, cada uma coberta com bacon canadense, um ovo pochê e molho holandês.',
            'ingredientes' => "4 ovos grandes\n2 muffins ingleses, cortados ao meio\n4 fatias de bacon canadense ou presunto\n1 colher de sopa de vinagre branco\nPara o molho holandês:\n3 gemas de ovo grandes\n1 colher de sopa de suco de limão fresco\n1/2 xícara de manteiga sem sal, derretida\nPitada de pimenta caiena\nSal a gosto",
            'modo_preparo' => "Prepare o molho holandês: em uma tigela sobre banho-maria em fogo baixo, bata as gemas com o suco de limão até engrossar levemente. Adicione a manteiga derretida em fio, batendo sem parar até formar um creme liso. Tempere com sal e pimenta caiena e mantenha aquecido.\nAqueça uma frigideira, doure as fatias de bacon canadense ou presunto e toste as metades dos muffins ingleses com um pouco de manteiga.\nEm uma panela, leve água para ferver suavemente em fogo baixo e adicione o vinagre branco. Quebre cada ovo em uma xícara e deslize com cuidado na água. Cozinhe por cerca de 3 minutos, até a clara firmar e a gema ficar cremosa. Retire com uma escumadeira.\nMonte o prato colocando o bacon sobre os muffins tostados, acomode o ovo pochê por cima e finalize generosamente com o molho holandês.",
            'imagem'       => 'IMG/ovo-benedict.png',
        ],
        [
            'titulo'       => 'Bife Wellington',
            'descricao'    => 'Um clássico da alta gastronomia britânica preparado com filé mignon selado, envolvido em duxelles de cogumelos, presunto cru e assado em uma crosta dourada de massa folhada.',
            'ingredientes' => "1 peça de filé mignon limpa (cerca de 800 g)\n1 rolo de massa folhada pronta\n400 g de cogumelos Paris frescos bem picados\n8 fatias de presunto de Parma\n2 colheres de sopa de mostarda Dijon\n2 dentes de alho picados\n2 colheres de sopa de manteiga e azeite\n1 gema batida para pincelar\nSal e pimenta-do-reino a gosto",
            'modo_preparo' => "Tempere o filé mignon com sal e pimenta-do-reino. Sele toda a superfície em frigideira bem quente com azeite por cerca de 2 minutos de cada lado. Retire, pincele com a mostarda Dijon e deixe esfriar.\nPrepare a duxelles: refogue os cogumelos picados com alho e manteiga em fogo médio-alto até secar completamente toda a água. Tempere e deixe esfriar.\nSobre plástico-filme, disponha as fatias de presunto de Parma levemente sobrepostas, espalhe a pasta de cogumelos por cima e acomode o filé mignon. Enrole bem firme em formato de cilindro e leve à geladeira por 20 minutos.\nAbra a massa folhada, retire o plástico-filme da carne e envolva-a completamente com a massa, selando bem as bordas. Pincele com a gema batida, faça riscos suaves com as costas de uma faca e asse em forno pré-aquecido a 200 °C por 30 a 35 minutos até dourar. Deixe descansar 10 minutos antes de fatiar.",
            'imagem'       => 'IMG/bife-wellington.png',
        ],
    ];

    $chefIdRaw = db()->query('SELECT id FROM chefs ORDER BY id LIMIT 1')->fetchColumn();
    if ($chefIdRaw === false) {
        return;
    }
    $chefId = (int)$chefIdRaw;
    $catId  = (int)(db()->query('SELECT id FROM categorias ORDER BY id LIMIT 1')->fetchColumn() ?: 1);

    $check = db()->prepare('SELECT id, ingredientes FROM receitas WHERE titulo = :t LIMIT 1');
    $upd   = db()->prepare(
        'UPDATE receitas
         SET descricao = :d, ingredientes = :i, modo_preparo = :m, imagem = :img
         WHERE id = :id'
    );
    $ins   = db()->prepare(
        'INSERT INTO receitas (titulo, chef_id, categoria_id, usuario_id, descricao, ingredientes, modo_preparo, imagem)
         VALUES (:t, :ch, :cat, NULL, :d, :i, :m, :img)'
    );

    foreach ($destaques as $item) {
        if (in_array($item['titulo'], $excluidas, true)) {
            continue;
        }
        $check->execute([':t' => $item['titulo']]);
        $existente = $check->fetch();
        if ($existente) {
            if (strpos((string)$existente['ingredientes'], "\n") === false) {
                $upd->execute([
                    ':d'   => $item['descricao'],
                    ':i'   => $item['ingredientes'],
                    ':m'   => $item['modo_preparo'],
                    ':img' => $item['imagem'],
                    ':id'  => (int)$existente['id'],
                ]);
            }
        } else {
            $ins->execute([
                ':t'   => $item['titulo'],
                ':ch'  => $chefId,
                ':cat' => $catId,
                ':d'   => $item['descricao'],
                ':i'   => $item['ingredientes'],
                ':m'   => $item['modo_preparo'],
                ':img' => $item['imagem'],
            ]);
        }
    }
}

// Lista receitas para a tela receitas.php (priorizando Ovo Benedict e Bife Wellington em "Mais Buscados")
function listarReceitasPagina(string $busca = ''): array {
    garantirReceitasDestaque();

    if ($busca !== '') {
        return buscarReceitas($busca);
    }

    $sql = "SELECT r.id, r.titulo, r.descricao, r.ingredientes, r.modo_preparo, r.imagem,
                   c.nome AS chef, cat.nome AS categoria
            FROM receitas r
            JOIN chefs c ON c.id = r.chef_id
            JOIN categorias cat ON cat.id = r.categoria_id
            WHERE r.imagem NOT IN ('IMG/henrique-fogaca.png', 'IMG/erick-jacquin.png')
            ORDER BY
              CASE r.titulo
                WHEN 'Ovo Benedict' THEN 1
                WHEN 'Bife Wellington' THEN 2
                ELSE 3
              END,
              r.id ASC";
    return db()->query($sql)->fetchAll();
}

/* ---------------------- UPLOAD ---------------------- */

// Valida tipo real, tamanho e extensão do arquivo enviado.
// Retorna o caminho relativo salvo ou '' se algo estiver errado.
function uploadImagem($campoFile, $prefixo = 'img') {
    if (!isset($_FILES[$campoFile]) || $_FILES[$campoFile]['error'] !== UPLOAD_ERR_OK) {
        return '';
    }

    $tmp = $_FILES[$campoFile]['tmp_name'];
    if ($_FILES[$campoFile]['size'] > 2 * 1024 * 1024) {
        return '';
    }

    $info = @getimagesize($tmp);
    $mimes = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    if ($info === false || !isset($mimes[$info['mime']])) {
        return '';
    }
    $extensao = $mimes[$info['mime']];

    if (!is_dir(PASTA_IMG)) {
        mkdir(PASTA_IMG, 0755, true);
    }

    $nomeLimpo = preg_replace('/[^a-z0-9_-]+/', '-', strtolower($prefixo)) ?: 'img';
    $nomeArquivo = $nomeLimpo . '-' . uniqid() . '.' . $extensao;

    return move_uploaded_file($tmp, PASTA_IMG . $nomeArquivo) ? 'IMG/' . $nomeArquivo : '';
}
