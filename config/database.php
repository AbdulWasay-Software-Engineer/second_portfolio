<?php
/**
 * PDO connection helper.
 * Returns null instead of throwing when MySQL is unreachable,
 * so the public site can fall back to seed content gracefully.
 */

declare(strict_types=1);

function db(): ?PDO
{
    static $pdo     = null;
    static $attempt = false;

    if ($attempt) {
        return $pdo;
    }
    $attempt = true;

    $config = require __DIR__ . '/config.php';
    $db     = $config['db'];

    $dsn = sprintf(
        'mysql:host=%s;port=%d;dbname=%s;charset=%s',
        $db['host'],
        (int) $db['port'],
        $db['name'],
        $db['charset']
    );

    try {
        $pdo = new PDO($dsn, $db['user'], $db['pass'], [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
            PDO::ATTR_STRINGIFY_FETCHES  => false,
        ]);
    } catch (PDOException $e) {
        $pdo = null;
    }

    return $pdo;
}

/**
 * Connection used by install.php — connects without selecting a database.
 */
function db_server(): ?PDO
{
    $config = require __DIR__ . '/config.php';
    $db     = $config['db'];

    try {
        return new PDO(
            sprintf('mysql:host=%s;port=%d;charset=%s', $db['host'], (int) $db['port'], $db['charset']),
            $db['user'],
            $db['pass'],
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
        );
    } catch (PDOException $e) {
        return null;
    }
}
