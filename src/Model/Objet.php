<?php

namespace Box\Model;

use PDO;

class Objet {

    private PDO $pdo;

    public function __construct(PDO $pdo){
        $this->pdo = $pdo;
    }
}