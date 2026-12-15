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

?>

