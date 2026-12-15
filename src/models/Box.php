<?php

namespace Box\Models;

use Box\DataBase\DataBase;
use PDO;

class Box
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = DataBase::connexionPdo();
    }

    public function getBoxVolume(float $volume): ?array
    {
        $stmt = $this->pdo->prepare(
                'SELECT * 
                FROM box
                WHERE capacite_m3 >= :volume
                ORDER BY capacite_m3 ASC
                LIMIT 1'
                );
        $stmt->execute([':volume' => $volume]);

        $box = $stmt->fetch();

        return $box === false ? null : $box;
    }

    public function getAllBox(): array
    {
        $stmt = $this->pdo->query(
                'SELECT * 
                FROM box 
                ORDER BY capacite_m3 ASC'
                );

        return $stmt->fetchAll();
    }

    public function getBoxId(int $id): array
    {
        $stmt = $this->pdo->prepare(
                'SELECT * FROM box 
                WHERE id = :id'
                );
        $stmt->execute([':id' => $id]);

        $box = $stmt->fetch();

        return $box;
    }
}