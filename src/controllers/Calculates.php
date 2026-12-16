<?php

namespace Box\controllers;

use Box\Models\Calculate;
use Box\Models\Box;
use PDO;

class Calculates{

    private Calculate $calculateModel;
    private Box $boxModel;

    public function __construct()
    {
        $this->calculateModel = new Calculate();
        $this->boxModel = new Box();
    }

}