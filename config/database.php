<?php

declare(strict_types=1);

/**
 * Creates a PDO connection to the MySQL helpdesk database.
 * Defaults match standard local XAMPP/Laragon installations and can be overridden via environment variables.
 */
function getDbConnection(): PDO
{
    $host = getenv('DB_HOST') ?: '127.0.0.1';
    $port = getenv('DB_PORT') ?: '3306';
    $dbname = getenv('DB_NAME') ?: 'gfc_helpdesk';
    $username = getenv('DB_USER') ?: 'root';
    $password = getenv('DB_PASS') !== false ? (string) getenv('DB_PASS') : '';

    $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', $host, $port, $dbname);

    return new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
}
