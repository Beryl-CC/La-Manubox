<?php

namespace Box\Models;

use Box\DataBase\DataBase;
use PDO;

class Devis
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = DataBase::connexionPdo();
    }

    public function creerDevis(array $client, array $lignes): int
    {

        $calculate = new Calculate();
        $volume = $calculate->getVolumeCoef($lignes);

        $boxModel = new Box();
        $box = $boxModel->getBoxVolume($volume);

        if ($box === null) {
            $boxId = null;
            $prix = null;
        } else {
            $boxId = $box['id'];
            $prix = $box['prix_mensuel'];
        }

        $stmt = $this->pdo->prepare(
                'INSERT INTO devis (nom, email, telephone, date_debut, duree_mois, volume, box_id, prix_mensuel_devis)
                VALUES (:nom, :email, :telephone, :date_debut, :duree_mois, :volume, :box_id, :prix)'
                );

        $parametres = [
            ':nom' => $client['nom'],
            ':email' => $client['email'],
            ':telephone' => $client['telephone'],
            ':date_debut' => $client['date_debut'],
            ':duree_mois' => $client['duree_mois'],
            ':volume' => $volume,
            ':box_id' => $boxId,
            ':prix' => $prix,
        ];
        $stmt->execute($parametres);

        $devisId = $this->pdo->lastInsertId();
        $devisId = (int) $devisId;

        $stmt = $this->pdo->prepare(
                'INSERT INTO devis_objets (devis_id, objet_id, quantite, nom, longueur_cm, largeur_cm, hauteur_cm)
                SELECT :devis_id, id, :quantite, nom, longueur_cm, largeur_cm, hauteur_cm
                FROM objets
                WHERE id = :objet_id'
                );

        foreach ($lignes as $ligne) {
            $parametres = [
                ':devis_id' => $devisId,
                ':quantite' => $ligne['quantite'],
                ':objet_id' => $ligne['id'],
            ];
            $stmt->execute($parametres);
        }

        return $devisId;
    }

    public function getDevisId(int $id): array
    {
        $this->pdo = DataBase::connexionPdo();

        $stmt = $this->pdo->prepare(
                'SELECT devis.*, box.nom AS box_nom
                FROM devis
                LEFT JOIN box ON box.id = devis.box_id
                WHERE devis.id = :devis_id'
                );
        $stmt->execute([':devis_id' => $id]);

        $devis = $stmt->fetch();

        return $devis;
    }

    public function getLignesDevis(int $id): array
    {
        $stmt = $this->pdo->prepare(
                'SELECT nom, quantite
                FROM devis_objets
                WHERE devis_id = :devis_id'
                );
        $stmt->execute([':devis_id' => $id]);

        return $stmt->fetchAll();
    }

}