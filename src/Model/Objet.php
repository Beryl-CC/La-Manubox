<?php

namespace Box\Model;
use Box\DataBase\DataBase;
use PDO;

class Objet {

    private $pdo;

    public function __construct(){
        $this->pdo = DataBase::connexionPdo();
    }
}