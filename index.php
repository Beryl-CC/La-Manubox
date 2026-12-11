<?php
require __DIR__ . '/vendor/autoload.php';

use Box\DataBase\DataBase;

$pdo = DataBase::connexionPdo();

$objets = $pdo->query(
    'SELECT objets.*, pieces.slug AS piece
     FROM objets
     JOIN pieces ON pieces.id = objets.piece_id
     ORDER BY pieces.id, objets.nom'
)->fetchAll();

$parPiece = [];
foreach ($objets as $objet) {
    $parPiece[$objet['piece']][] = $objet;
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>La Manubox</title>
    <link rel="stylesheet" href="/assets/css/main.css">
</head>
<body>
    <header class="header-site">
        <a href="/templates/default.php"> <img src="" alt="Logo de mon site"> </a>
    </header>

    <main>
        <section>
    <h1>Bibliothèque d'objets</h1>

    <?php foreach ($parPiece as $piece => $liste): ?>
        <h2><?= $piece ?></h2>

        <ul>
            <?php foreach ($liste as $objet): ?>
                <?php $volume = $objet['longueur_cm'] * $objet['largeur_cm'] * $objet['hauteur_cm']; ?>

                <li data-id="<?= (int) $objet['id'] ?>"
                    data-volume="<?= $volume, 3 ?>">

                    <?= $objet['nom'] ?>
                    (<?= $objet['longueur_cm'] ?> cm x
                    <?= $objet['largeur_cm'] ?> cm x
                    <?= $objet['hauteur_cm'] ?> cm)

                    <button type="button">Ajouter</button>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endforeach; ?>
</section>

<section class="chargement">
    <h2>Votre chargement</h2>

    <ul data-liste></ul>
    <p data-vide>Glissez vos objets ici.</p>
</section>

<section class="resultat">
    <h2>Votre box</h2>

    <p>volume total : <strong data-volume-total>0</strong> m³</p>
    <p>box recommandé : <strong data-box-nom>-</strong></p>
    <p>prix : <strong data-box-prix>-</strong> € / mois</p>
</section>
    </main>

    <footer>

    </footer>
</body>
</html>