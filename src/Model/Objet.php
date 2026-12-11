<?php

namespace Box\Model;

use Box\DataBase\DataBase;
use PDO;

class Objet
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = DataBase::connexionPdo();
    }

    public function getObjetId(int $id): array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM objets WHERE id = :id');
        $stmt->execute([':id' => $id]);

        $objet = $stmt->fetch(PDO::FETCH_ASSOC);

        return $objet;
    }
}