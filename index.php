<?php
require __DIR__ . '/vendor/autoload.php';

use Box\DataBase\DataBase;

$pdo = DataBase::connexionPdo();
$objets = $pdo->query('SELECT * FROM objets')->fetchAll();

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

    <ul>
        <?php foreach ($objets as $objet): ?>
            <?php $volume = $objet['longueur_cm'] * $objet['largeur_cm'] * $objet['hauteur_cm']; ?>

            <li data-id="<?= (int) $objet['id'] ?>"
                data-volume="<?= round($volume, 3) ?>">

                <?= htmlspecialchars($objet['nom']) ?>
                (<?= round($objet['longueur_cm']) ?> ×
                <?= round($objet['largeur_cm']) ?> ×
                <?= round($objet['hauteur_cm']) ?> cm)

                <button type="button">Ajouter</button>
            </li>
        <?php endforeach; ?>
    </ul>
        </section>
    </main>

    <footer>

    </footer>
</body>
</html>