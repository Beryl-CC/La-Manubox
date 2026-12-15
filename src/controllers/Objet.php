<?php

namespace Box\Controllers;
use Box\Models\Objets;

class Objet{

    private Objets $objetsModel;

    public function __construct()
    {
        $this->objetsModel = new Objets();   
    }

    public function pieces_crtl(){

    $parPiece = $this->objetsModel->getAllObjetByPiece();

    }

}
