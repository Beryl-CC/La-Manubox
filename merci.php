<?php
require __DIR__ . '/vendor/autoload.php';

use Box\Models\Devis;

$id = (int) $_GET['id'];

$devisModel = new Devis();
$devis = $devisModel->getDevisId($id);

$lignes = $devisModel->getLignesDevis($id);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Merci pour votre box !</title>
</head>
<body>
    <main>
        <h1>Merci <?= htmlspecialchars($devis['nom']) ?> !</h1>
        <p>Votre demande de devis n°<?= (int) $devis['id'] ?> a bien été enregistrée.</p>

        <h2>Récapitulatif</h2>
        <ul>
            <li>Début : <?= htmlspecialchars($devis['date_debut']) ?></li>
            <li>Durée : <?= (int) $devis['duree_mois'] ?> mois</li>
            <li>Volume estimé : <?= htmlspecialchars($devis['volume']) ?> m³</li>

            <?php if ($devis['box_id'] === null): ?>
                <li>Box : plus de 20 m³, nous vous contacterons directement.</li>
            <?php else: ?>
                <li>Box recommandée : <?= htmlspecialchars($devis['box_nom']) ?></li>
                <li>Prix : <?= htmlspecialchars($devis['prix_mensuel_devis']) ?> € / mois</li>
            <?php endif; ?>
        </ul>

        <h2>Vos objets</h2>
        <ul>
            <?php foreach ($lignes as $ligne): ?>
                <li><?= htmlspecialchars($ligne['nom']) ?> × <?= (int) $ligne['quantite'] ?></li>
            <?php endforeach; ?>
        </ul>

        <p><a href="index.php">Retour à l'acceuil</a></p>
    </main>
</body>
</html>