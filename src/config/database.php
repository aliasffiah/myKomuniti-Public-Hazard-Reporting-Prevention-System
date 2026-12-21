<?php
if (!defined('MK_APP')) { http_response_code(404); exit; }

function db(): PDO {
    static $pdo;
    if (!$pdo) {
        $port = (int)(getenv('MK_PORT') ?: 3307);
        $username = getenv('MK_USER');
        $password = getenv('MK_PASSWORD');
        if (!$username && !in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1','::1'], true)) {
            throw new RuntimeException('Configure database credentials for network access.');
        }
        $pdo = new PDO("mysql:host=127.0.0.1;port=$port;dbname=mykomuniti;charset=utf8mb4",
            $username ?: 'root', $password === false ? '' : $password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]);
        $pdo->exec("SET time_zone = '+08:00'");
    }
    return $pdo;
}
function queryDB(string $sql, array $params = []): PDOStatement {
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt;
}
