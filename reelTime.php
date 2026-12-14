<?php
require __DIR__ . '/vendor/autoload.php';

use Box\Model\Calculate;
use Box\Model\Box;

header('Content-Type: application/json');

$donnees = json_decode(file_get_contents('php://input'), true);
$lignes = $donnees['lignes'] ?? [];

$volume = (new Calculate())->getVolumeCoef($lignes);
$box = (new Box())->getBoxPourVolume($volume);


echo json_encode(['volume' => $volume, 'box' => $box]);