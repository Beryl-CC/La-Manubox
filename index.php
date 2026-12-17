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

$calculModel = new Calculates();
$devisModel = new DevisCtrl();
$objetModel = new Objet();

$page = $_GET['page'] ?? '';

match ($page) {
    'calcul' => $calculModel->calculCtrl(),
    'devis'  => $devisModel->devisConfirmCtrl(),
    'merci'  => $devisModel->merciCtrl(),
    default  => $objetModel->piecesCrtl(),
};