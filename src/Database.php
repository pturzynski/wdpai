<?php

declare(strict_types=1);

namespace App;

use PDO;
use PDOException;
use RuntimeException;

final class Database
{
    private string $host;
    private int $port;
    private string $database;
    private string $username;
    private string $password;

    public function __construct()
    {
        $this->host = (string) (getenv('DB_HOST') ?: 'db');
        $this->port = (int) (getenv('DB_PORT') ?: 5432);
        $this->database = (string) (getenv('DB_NAME') ?: 'appdb');
        $this->username = (string) (getenv('DB_USER') ?: 'appuser');
        $this->password = (string) (getenv('DB_PASSWORD') ?: '');
    }

    public function connect(): PDO
    {
        $dsn = sprintf(
            'pgsql:host=%s;port=%d;dbname=%s',
            $this->host,
            $this->port,
            $this->database,
        );

        try {
            return new PDO($dsn, $this->username, $this->password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $exception) {
            throw new RuntimeException(
                'Nie udało się połączyć z bazą danych.',
                0,
                $exception,
            );
        }
    }
}
