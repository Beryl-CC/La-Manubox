<section class="finaliser" aria-labelledby="finaliser-titre">
    <h2 class="finaliser__titre" id="finaliser-titre">Dernière étape</h2>
    <p class="finaliser__intro">Dis-nous qui tu es et quand tu veux commencer.</p>

    <div class="finaliser__grille">
        <aside class="recap" aria-labelledby="recap-titre">
            <div class="recap__entete">
                <div>
                    <h3 class="recap__titre" id="recap-titre">Ta box</h3>
                    <p class="recap__nom">
                        <span data-box-nom>-</span>
                        <span data-box-capacite></span>
                    </p>
                </div>

                <div class="recap__actions">
                    <p class="recap__prix">
                        <span data-box-prix>-</span> € / mois
                    </p>
                    <a class="recap__lien" href="#bibliotheque">Changer de box</a>
                </div>
            </div>

            <div class="recap__corps">
                <div class="cubes" data-cubes-bloc hidden>
                    <div class="cubes__grille" data-cubes role="img"></div>
                </div>

                <div class="recap__resume">
                    <p class="recap__volume">
                        <span data-volume-total>0</span> m³
                    </p>
                    <p class="recap__detail" data-recap-detail hidden>
                        sur <span data-box-capacite-detail>—</span> m³ · il reste
                        <span data-volume-reste>—</span> m³
                    </p>
                    <p class="cubes__legende" data-cubes-legende hidden>1 carré = 1 m³</p>
                </div>
            </div>
        </aside>

        <section class="bibliotheque" id="bibliotheque">
            <h1 class="bibliotheque__titre">Bibliothèque d'objets</h1>

            <?php foreach ($parPiece as $piece => $liste): ?>
                <details class="piece"<?= array_key_first($parPiece) === $piece ? ' open' : '' ?>>
                    <summary class="piece__titre"><?= htmlspecialchars(ucfirst($piece)) ?></summary>

                    <ul class="piece__liste">
                        <?php foreach ($liste as $objet): ?>
                            <?php $volume = $objet['longueur_cm'] * $objet['largeur_cm'] * $objet['hauteur_cm'] / 1000000; ?>

                            <li class="objet"
                                data-id="<?= (int) $objet['id'] ?>"
                                data-nom="<?= htmlspecialchars($objet['nom']) ?>"
                                data-volume="<?= round($volume, 3) ?>">

                                <div class="objet__infos">
                                    <span class="objet__nom"><?= htmlspecialchars($objet['nom']) ?></span>
                                    <span class="objet__dimensions">
                                        <?= (int) $objet['longueur_cm'] ?> x
                                        <?= (int) $objet['largeur_cm'] ?> x
                                        <?= (int) $objet['hauteur_cm'] ?> cm
                                    </span>
                                </div>

                                <div class="objet__actions">
                                    <button class="objet__bouton objet__bouton--retirer" type="button" data-action="supprimer"
                                            aria-label="Retirer : <?= htmlspecialchars($objet['nom']) ?>">-</button>
                                    <span class="objet__compteur" data-compteur>0</span>
                                    <button class="objet__bouton objet__bouton--ajouter" type="button" data-action="ajouter"
                                            aria-label="Ajouter : <?= htmlspecialchars($objet['nom']) ?>">+</button>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </details>
            <?php endforeach; ?>
        </section>

        <form class="devis" method="post" action="index.php?page=devis">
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
    </div>
</section>