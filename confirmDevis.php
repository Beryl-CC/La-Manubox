<?php
session_start();

require __DIR__ . '/vendor/autoload.php';

use Box\controllers\DevisCtrl;

$controller = new DevisCtrl();
$controller->devisConfirmCtrl();