<section class="bibliotheque">
    <h1 class="bibliotheque__titre">Bibliothèque d'objets</h1>

    <?php foreach ($parPiece as $piece => $liste): ?>
        <div class="piece">
            <h2 class="piece__titre"><?= htmlspecialchars(ucfirst($piece)) ?></h2>

            <ul class="piece__liste">
                <?php foreach ($liste as $objet): ?>
                    <?php $volume = $objet['longueur_cm'] * $objet['largeur_cm'] * $objet['hauteur_cm'] / 1000000; ?>

                    <li class="objet"
                        data-id="<?= (int) $objet['id'] ?>"
                        data-nom="<?= htmlspecialchars($objet['nom']) ?>"
                        data-volume="<?= round($volume, 3) ?>">

                        <span class="objet__nom"><?= htmlspecialchars($objet['nom']) ?></span>
                        <span class="objet__dimensions">
                            <?= (int) $objet['longueur_cm'] ?> x
                            <?= (int) $objet['largeur_cm'] ?> x
                            <?= (int) $objet['hauteur_cm'] ?> cm
                        </span>

                        <div class="objet__actions">
                            <button class="objet__bouton objet__bouton--retirer" type="button" data-action="supprimer">-</button>
                            <span class="objet__compteur" data-compteur>0</span>
                            <button class="objet__bouton objet__bouton--ajouter" type="button" data-action="ajouter">+</button>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endforeach; ?>
</section>

<section class="resultat">
    <h2 class="resultat__titre">Votre box</h2>

    <p class="resultat__ligne">
        Volume total : <strong class="resultat__valeur" data-volume-total>0</strong> m³
    </p>
    <p class="resultat__ligne">
        Box recommandée : <strong class="resultat__valeur" data-box-nom>-</strong>
    </p>
    <p class="resultat__ligne">
        Prix : <strong class="resultat__valeur" data-box-prix>-</strong> € / mois
    </p>
</section>

<section class="devis">
    <h2 class="devis__titre">Demande de devis</h2>

    <form class="devis__formulaire" method="post" action="index.php?page=devis">
        <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf']) ?>">
        <input type="hidden" name="objets" data-objets value="[]">

        <div class="devis__champ">
            <label class="devis__label" for="nom">Nom</label>
            <input class="devis__input" type="text" id="nom" name="nom" required>
        </div>

        <div class="devis__champ">
            <label class="devis__label" for="email">Email</label>
            <input class="devis__input" type="email" id="email" name="email" required>
        </div>

        <div class="devis__champ">
            <label class="devis__label" for="telephone">Téléphone</label>
            <input class="devis__input" type="tel" id="telephone" name="telephone">
        </div>

        <div class="devis__champ">
            <label class="devis__label" for="date_debut">Date de début</label>
            <input class="devis__input" type="date" id="date_debut" name="date_debut" required>
        </div>

        <div class="devis__champ">
            <label class="devis__label" for="duree_mois">Durée estimée (en mois)</label>
            <input class="devis__input" type="number" id="duree_mois" name="duree_mois" min="1" max="60" value="3" required>
        </div>

        <button class="devis__bouton" type="submit">Envoyer ma demande</button>
    </form>
</section>