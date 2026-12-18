<?php

namespace Box\Models;

use Box\DataBase\DataBase;
use PDO;

class Objets
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = DataBase::connexionPdo();
    }

    public function getObjetId(int $id): array
    {
        $stmt = $this->pdo->prepare(
                'SELECT * 
                FROM objets 
                WHERE id = :id'
                );
        $stmt->execute([':id' => $id]);

        $objet = $stmt->fetch();

        return $objet;
    }

    public function getAllObjetByPiece(): array
    {
        $stmt = $this->pdo->query(
                'SELECT objets.*, pieces.slug AS piece
                FROM objets
                JOIN pieces ON pieces.id = objets.piece_id
                ORDER BY pieces.id, objets.nom'
                );

        $parPiece = [];
        foreach ($stmt->fetchAll() as $objet) {
            $parPiece[$objet['piece']][] = $objet;
        }

        return $parPiece;
    }
}