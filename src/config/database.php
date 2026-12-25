<?php
if (!defined('MK_APP')) {
    http_response_code(404);
    exit;
}

function db(): PDO {
    // Use one connection for the whole transaction.
    static $connection = null;
    if ($connection !== null) {
        return $connection;
    }

    $port = getenv('MK_PORT');
    $username = getenv('MK_USER');
    $password = getenv('MK_PASSWORD');
    if (!$port) {
        $port = 3307;
    }
    if (!$username) {
        $address = $_SERVER['REMOTE_ADDR'] ?? '';
        if ($address !== '127.0.0.1' && $address !== '::1') {
            throw new RuntimeException('Configure database credentials for network access.');
        }
        $username = 'root';
    }
    if ($password === false) {
        $password = '';
    }

    $port = (int) $port;
    $dsn = "mysql:host=127.0.0.1;port=$port;dbname=mykomuniti;charset=utf8mb4";
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false
    ];
    $connection = new PDO($dsn, $username, $password, $options);
    $connection->exec("SET time_zone = '+08:00'"); // Malaysia time
    return $connection;
}

// Match each ? with the next value.
function queryDB(string $sql, array $params = []): PDOStatement {
    $statement = db()->prepare($sql);
    $statement->execute($params);
    return $statement;
}
