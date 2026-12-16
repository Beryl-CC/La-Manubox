<?php

namespace Box\controllers;

use Box\Models\Calculate;
use Box\Models\Box;

class Calculates
{
    private Calculate $calculateModel;
    private Box $boxModel;

    public function __construct()
    {
        $this->calculateModel = new Calculate();
        $this->boxModel = new Box();
    }

    public function calculCtrl()
    {
        header('Content-Type: application/json');

        $donnees = json_decode(file_get_contents('php://input'), true);
        $lignes = $donnees['lignes'] ?? [];

        $volume = $this->calculateModel->getVolumeCoef($lignes);
        $box = $this->boxModel->getBoxVolume($volume);

        echo json_encode(['volume' => $volume, 'box' => $box]);
    }
}