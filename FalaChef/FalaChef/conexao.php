<?php
/*
 * Conexão com o MySQL (PDO).
 * Ajuste os valores abaixo conforme o seu servidor (XAMPP padrão: root, sem senha).
 * Em produção, prefira definir as variáveis de ambiente DB_HOST, DB_NAME, DB_USER e DB_PASS
 * em vez de gravar a senha no código.
 */
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_PORT', getenv('DB_PORT') ?: '3306');
define('DB_NAME', getenv('DB_NAME') ?: 'falachef');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: 'Senai@118');

function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $pdo = new PDO(
                'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4',
                DB_USER,
                DB_PASS,
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]
            );
        } catch (PDOException $e) {
            http_response_code(500);
            error_log('Fala Chef - erro de conexão MySQL: ' . $e->getMessage());
            exit('Não foi possível conectar ao banco de dados. Verifique se o MySQL está ligado, se o bd.sql foi importado e os dados em conexao.php.');
        }
    }
    return $pdo;
}
