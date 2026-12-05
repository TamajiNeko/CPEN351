<?php
// Database configuration
define('DB_HOST', '127.0.0.1'); // using 127.0.0.1 is often faster/more reliable than localhost on Windows
define('DB_PORT', 3306);
define('DB_NAME', 'northwind');
define('DB_USER', 'tamji');
define('DB_PASS', 'neko7399');
define('DB_CHARSET', 'utf8mb4');

$db_connection_error = '';

function getDBConnection(): ?PDO {
    global $db_connection_error;
    static $pdo = null;

    if ($pdo === null) {
        $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            $db_connection_error = $e->getMessage();
            error_log('Database Connection Error: ' . $db_connection_error);
            return null;
        }
    }

    return $pdo;
}
