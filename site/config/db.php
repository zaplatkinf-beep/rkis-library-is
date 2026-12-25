<?php
declare(strict_types=1);

const DB_HOST = '127.0.0.1';
const DB_NAME = 'library_is';
const DB_USER = 'library_user';
const DB_PASS = 'LibSys_2026_Secure!';

function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $host = getenv('LIB_DB_HOST') ?: DB_HOST;
        $name = getenv('LIB_DB_NAME') ?: DB_NAME;
        $user = getenv('LIB_DB_USER') ?: DB_USER;
        $pass = getenv('LIB_DB_PASS') ?: DB_PASS;

        $dsn = sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', $host, $name);
        $pdo = new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
    return $pdo;
}
