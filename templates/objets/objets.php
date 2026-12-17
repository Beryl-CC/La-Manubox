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

                            <span data-compteur>x 0</span>
                            <button type="button" data-action="supprimer">Supprimer</button>
                            <button type="button" data-action="ajouter">Ajouter</button>

                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endforeach; ?>
        </section>

        <section class="resultat">
            <h2>Votre box</h2>

            <p>volume total : <strong data-volume-total>0</strong> m³</p>
            <p>box recommandé : <strong data-box-nom>-</strong></p>
            <p>prix : <strong data-box-prix>-</strong> € / mois</p>
        </section>

        <section class="devis">
            <h2>Demande de devis</h2>

            <form method="post" action="index.php?page=devis">
                <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf']) ?>">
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