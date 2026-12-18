<?php

namespace Box\DataBase;
use PDO;

class DataBase
{
    public static function connexionPdo(): PDO
    {
        $pdo = new PDO('sqlite:' . __DIR__ . '/database.sqlite', null, null, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        $pdo->exec('PRAGMA foreign_keys = ON');

        return $pdo;
    }
}