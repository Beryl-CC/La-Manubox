<?php
require __DIR__ . '/vendor/autoload.php';

use Box\Model\Objet;
use Box\Model\Calculate;

$objet = new Objet();

$parPiece = $objet->getAllObjetByPiece();

$calcul = new Calculate();
$lignes = [
    ['id' => 1, 'quantite' => 20],
    ['id' => 8, 'quantite' => 1],
];

var_dump($calcul->getExactVolume($lignes)); // 1.035 (ou 1.0350000000000001)
var_dump($calcul->getVolumeCoef($lignes)); // 1.35

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>La Manubox</title>
    <link rel="stylesheet" href="/assets/css/main.css">
    <script src="/assets/js/configurateur.js"></script>
</head>
<body>
    <header class="header-site">
        <a href="/"> <img src="/assets/img/LamanuBoxLogo.svgz" alt="La Manubox"> </a>
    </header>

    <main>
        <section>
    <h1>Bibliothèque d'objets</h1>

    <?php foreach ($parPiece as $piece => $liste): ?>
        <h2><?= $piece ?></h2>

        <ul>
            <?php foreach ($liste as $objet): ?>
                <?php $volume = $objet['longueur_cm'] * $objet['largeur_cm'] * $objet['hauteur_cm'] / 1000000; ?>

                <li data-id="<?= (int) $objet['id'] ?>"
                    data-nom="<?= htmlspecialchars($objet['nom']) ?>"
                    data-volume="<?= round($volume, 3) ?>">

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
    <h2>Chargement</h2>

    <ul data-liste></ul>
    <p data-vide>Glissez vos objets ici.</p>
</section>

<section class="resultat">
    <h2>Votre box</h2>

    <p>volume total : <strong data-volume-total>0</strong> m³</p>
    <p>box recommandé : <strong data-box-nom>-</strong></p>
    <p>prix : <strong data-box-prix>-</strong> € / mois</p>
</section>

<section class="devis">
    <h2>Demande de devis</h2>

    <form method="post" action="devis.php">
        <input type="hidden" name="objets" data-objets value="[]">

        <label for="nom">Nom</label>
        <input type="text" id="nom" name="nom" required>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" required>

        <label for="telephone">Téléphone</label>
        <input type="tel" id="telephone" name="telephone">

        <label for="date_debut">Date de début</label>
        <input type="date" id="date_debut" name="date_debut" required>

        <label for="duree_mois">Durée estimée (en mois)</label>
        <input type="number" id="duree_mois" name="duree_mois" min="1" max="60" value="3" required>

        <button type="submit">Envoyer ma demande</button>
    </form>
</section>
    </main>

    <footer>

    </footer>
</body>
</html>