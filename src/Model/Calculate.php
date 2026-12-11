<?php

namespace Box\Model;

class Calculate
{
    private Objet $objet;
    private float $coefficient;

    public function __construct()
    {
        $this->objet = new Objet();

        $config = require __DIR__ . '/../../config.php';
        $this->coefficient = $config['coefficient'];
    }

    public function getVolume(array $ligne): float
    {
        $quantite = filter_var($ligne['quantite']);
        $objet = $this->objet->getObjetId($ligne['id']);
        $calculate = $objet['longueur_cm'] * $objet['largeur_cm'] * $objet['hauteur_cm'] ;
       return $calculate * $quantite;
    }
}