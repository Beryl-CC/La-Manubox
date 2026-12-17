<?php

session_start();

require __DIR__ . '/vendor/autoload.php';

use Box\controllers\Objet;
use Box\controllers\DevisCtrl;
use Box\controllers\Calculates;

define('DOCUMENT_ROOT', __DIR__);

if (!isset($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

$page = $_GET['page'] ?? '';

match ($page) {
    'calcul' => (new Calculates())->calculCtrl(),
    'devis'  => (new DevisCtrl())->devisConfirmCtrl(),
    'merci'  => (new DevisCtrl())->merciCtrl(),
    default  => (new Objet())->piecesCrtl(),
};