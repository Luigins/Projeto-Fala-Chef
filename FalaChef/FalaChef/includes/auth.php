<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../conexao.php';

function buscarUsuarioPorLogin(string $login): ?array {
    $st = db()->prepare('SELECT id, usuario, email, senha FROM usuarios WHERE usuario = :l OR email = :l2 LIMIT 1');
    $st->execute([':l' => $login, ':l2' => $login]);
    return $st->fetch() ?: null;
}

function usuarioExiste(string $usuario, string $email): bool {
    $st = db()->prepare('SELECT 1 FROM usuarios WHERE usuario = :u OR email = :e LIMIT 1');
    $st->execute([':u' => $usuario, ':e' => $email]);
    return (bool)$st->fetchColumn();
}

// Retorna o id do novo usuário
function criarUsuario(string $usuario, string $email, string $senha): int {
    $st = db()->prepare('INSERT INTO usuarios (usuario, email, senha) VALUES (:u, :e, :s)');
    $st->execute([
        ':u' => $usuario,
        ':e' => $email,
        ':s' => password_hash($senha, PASSWORD_DEFAULT),
    ]);
    return (int)db()->lastInsertId();
}

function exigirLogin() {
    if (empty($_SESSION['usuario'])) {
        header('Location: login.php');
        exit;
    }
}
