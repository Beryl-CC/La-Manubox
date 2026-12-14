<?php

namespace Box\Model;

use Box\DataBase\DataBase;

class Devis
{
    public function creerDevis(array $client, array $lignes): int
    {
        $pdo = DataBase::connexionPdo();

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

        $sql = 'INSERT INTO devis (nom, email, telephone, date_debut, duree_mois, volume, box_id, prix_mensuel_devis)
                VALUES (:nom, :email, :telephone, :date_debut, :duree_mois, :volume, :box_id, :prix)';
        $stmt = $pdo->prepare($sql);

        $parametres = [
            ':nom'        => $client['nom'],
            ':email'      => $client['email'],
            ':telephone'  => $client['telephone'],
            ':date_debut' => $client['date_debut'],
            ':duree_mois' => $client['duree_mois'],
            ':volume'     => $volume,
            ':box_id'     => $boxId,
            ':prix'       => $prix,
        ];
        $stmt->execute($parametres);

        $devisId = $pdo->lastInsertId();
        $devisId = (int) $devisId;

        $sql = 'INSERT INTO devis_objets (devis_id, objet_id, quantite, nom, longueur_cm, largeur_cm, hauteur_cm)
                SELECT :devis_id, id, :quantite, nom, longueur_cm, largeur_cm, hauteur_cm
                FROM objets
                WHERE id = :objet_id';
        $stmt = $pdo->prepare($sql);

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
}