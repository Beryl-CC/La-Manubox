PRAGMA foreign_keys = ON;



DROP TABLE IF EXISTS objets;
DROP TABLE IF EXISTS box;
DROP TABLE IF EXISTS devis;
DROP TABLE IF EXISTS devis_objets;



CREATE TABLE objets (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    nom         TEXT NOT NULL,
    longueur_m  REAL NOT NULL,
    largeur_m   REAL NOT NULL,
    hauteur_m   REAL NOT NULL,
    FOREIGN KEY (piece_id) REFERENCES pieces(id)
);

CREATE TABLE box (
    id            INTEGER PRIMARY KEY AUTOINCREMENT,
    nom           TEXT NOT NULL,
    capacite_m3   REAL NOT NULL UNIQUE,
    prix_mensuel  REAL NOT NULL,
    description   TEXT,
    image         TEXT,
);

CREATE TABLE devis (
    id                  INTEGER PRIMARY KEY AUTOINCREMENT,
    nom                 TEXT NOT NULL,
    email               TEXT NOT NULL,
    telephone           TEXT,
    date_debut          TEXT NOT NULL,
    duree_mois          INTEGER NOT NULL,
    volume_brut         REAL NOT NULL,
    volume_ajuste       REAL NOT NULL,
    box_id              INTEGER,
    prix_mensuel_devis  REAL,
    FOREIGN KEY (box_id) REFERENCES box(id),
    FOREIGN KEY (box_secondaire_id) REFERENCES box(id)
);

CREATE TABLE devis_objets (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    devis_id    INTEGER NOT NULL,
    objet_id    INTEGER,
    quantite    INTEGER NOT NULL DEFAULT 1,
    nom         TEXT NOT NULL,
    longueur_m  REAL NOT NULL,
    largeur_m   REAL NOT NULL,
    hauteur_m   REAL NOT NULL,
    UNIQUE (devis_id, objet_id),
    FOREIGN KEY (devis_id) REFERENCES devis(id) ON DELETE CASCADE,
    FOREIGN KEY (objet_id) REFERENCES objets(id) ON DELETE SET NULL
);