<?php
require_once __DIR__ . '/config.php';

function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

$dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
        return $pdo;
    } catch (PDOException $e) {
        die('<div style="font-family:Arial;padding:25px;background:#fff3f3;border:1px solid #ffb3b3;border-radius:10px;margin:40px auto;max-width:850px"><h2>Database Connection Failed</h2><p>Please start XAMPP Apache & MySQL, import <b>database/microlearn_advanced.sql</b> in phpMyAdmin, and check <b>config/config.php</b>.</p><p><b>Error:</b> ' . htmlspecialchars($e->getMessage()) . '</p></div>');
    }
}
?>
