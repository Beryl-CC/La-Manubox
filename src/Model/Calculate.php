<?php

namespace Box\Model;

use Box\DataBase\DataBase;
use PDO;

class Calculate
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = DataBase::connexionPdo();
    }
}