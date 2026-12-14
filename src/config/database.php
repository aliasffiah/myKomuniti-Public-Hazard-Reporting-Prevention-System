<?php
function db(): PDO {
    static $pdo;
    if (!$pdo) {
        $port = (int)(getenv('MK_PORT') ?: 3306);
        $pdo = new PDO("mysql:host=127.0.0.1;port=$port;dbname=mykomuniti;charset=utf8mb4",
            getenv('MK_USER') ?: 'root', getenv('MK_PASSWORD') ?: '', [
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
