<?php
    $dateDebut = DateTime::createFromFormat('Y-m-d', $devis['date_debut']);
    $dateAffichee = $dateDebut ? $dateDebut->format('d/m/Y') : $devis['date_debut'];
    $volumeAffiche = rtrim(rtrim(number_format((float) $devis['volume'], 2, ',', ''), '0'), ',');
    $prixAffiche = $devis['prix_mensuel_devis'] !== null
        ? rtrim(rtrim(number_format((float) $devis['prix_mensuel_devis'], 2, ',', ''), '0'), ',')
        : null;
?>

<section class="merci" aria-labelledby="merci-titre">
    <header class="merci__entete">
        <h1 class="merci__titre" id="merci-titre">Merci <?= htmlspecialchars($devis['nom']) ?> !</h1>
        <p class="merci__intro">
            Votre demande de devis n°<strong><?= (int) $devis['id'] ?></strong> a bien été enregistrée.
        </p>
    </header>

    <div class="merci__grille">
        <article class="merci__carte" aria-labelledby="merci-recap-titre">
            <h2 class="merci__sous-titre" id="merci-recap-titre">Récapitulatif</h2>

            <dl class="merci__liste">
                <div class="merci__ligne">
                    <dt class="merci__terme">Début</dt>
                    <dd class="merci__valeur"><?= htmlspecialchars($dateAffichee) ?></dd>
                </div>

                <div class="merci__ligne">
                    <dt class="merci__terme">Durée</dt>
                    <dd class="merci__valeur"><?= (int) $devis['duree_mois'] ?> mois</dd>
                </div>

                <div class="merci__ligne">
                    <dt class="merci__terme">Volume estimé</dt>
                    <dd class="merci__valeur"><?= htmlspecialchars($volumeAffiche) ?> m³</dd>
                </div>

                <?php if ($devis['box_id'] === null): ?>
                    <div class="merci__ligne">
                        <dt class="merci__terme">Box</dt>
                        <dd class="merci__valeur">Plus de 20 m³, nous vous contacterons directement.</dd>
                    </div>
                <?php else: ?>
                    <div class="merci__ligne">
                        <dt class="merci__terme">Box recommandée</dt>
                        <dd class="merci__valeur"><?= htmlspecialchars($devis['box_nom']) ?></dd>
                    </div>

                    <div class="merci__ligne merci__ligne--prix">
                        <dt class="merci__terme">Prix</dt>
                        <dd class="merci__valeur">
                            <span class="merci__prix"><?= htmlspecialchars($prixAffiche) ?> € / mois</span>
                        </dd>
                    </div>
                <?php endif; ?>
            </dl>
        </article>

        <article class="merci__carte merci__carte--objets" aria-labelledby="merci-objets-titre">
            <h2 class="merci__sous-titre" id="merci-objets-titre">Vos objets</h2>

            <ul class="merci__objets">
                <?php foreach ($lignes as $ligne): ?>
                    <li class="merci__objet">
                        <span class="merci__objet-nom"><?= htmlspecialchars($ligne['nom']) ?></span>
                        <span class="merci__quantite">× <?= (int) $ligne['quantite'] ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </article>
    </div>

    <div class="merci__actions">
        <a class="merci__bouton" href="index.php">Retour à l'accueil</a>
    </div>
</section>
