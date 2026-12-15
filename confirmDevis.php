<?php
session_start();

require __DIR__ . '/vendor/autoload.php';

use Box\Model\Devis;


if (!isset($_POST['csrf']) || !isset($_SESSION['csrf'])) {
    http_response_code(403);
    die('Requête invalide.');
}

if (!hash_equals($_SESSION['csrf'], $_POST['csrf'])) {
    http_response_code(403);
    die('Requête invalide.');
}

$nom = '';
if (isset($_POST['nom'])) {
    $nom = trim($_POST['nom']);
}

$email = '';
if (isset($_POST['email'])) {
    $email = trim($_POST['email']);
}

$telephone = '';
if (isset($_POST['telephone'])) {
    $telephone = trim($_POST['telephone']);
}

$dateDebut = '';
if (isset($_POST['date_debut'])) {
    $dateDebut = $_POST['date_debut'];
}

$dureeMois = '';
if (isset($_POST['duree_mois'])) {
    $dureeMois = $_POST['duree_mois'];
}

$objetsJson = '[]';
if (isset($_POST['objets'])) {
    $objetsJson = $_POST['objets'];
}



?>

