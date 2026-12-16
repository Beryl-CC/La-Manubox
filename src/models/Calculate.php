<?php

namespace Box\Models;

class Calculate
{
    private Objets $objet;
    private float $coefficient;

    public function __construct()
    {
        $this->objet = new Objets();

        $config = require __DIR__ . '/../../config.php';
        $this->coefficient = $config['coefficient'];
    }

    public function getVolume(array $ligne): float
    {
        $quantite = filter_var($ligne['quantite']);
        $objet = $this->objet->getObjetId($ligne['id']);
        $calculate = $objet['longueur_cm'] * $objet['largeur_cm'] * $objet['hauteur_cm'] / 1000000;
        return $calculate * $quantite;
    }

    public function getExactVolume(array $lignes): float
    {
        $total = 0.0;
        foreach ($lignes as $ligne)
        {
            $total += $this->getVolume($ligne);
        }
        return $total;
    }

    public function getVolumeCoef(array $lignes): float
    {
        return round($this->getExactVolume($lignes) * $this->coefficient, 2);
    }
}