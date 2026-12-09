<?php

namespace Box\Database;
use PDO;

function connexionPdo() : PDO
    {
        $pdo = new PDO('sqlite:' . __DIR__ . '/database.sqlite', null, null, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);

        return $pdo;
    }