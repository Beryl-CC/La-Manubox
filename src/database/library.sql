PRAGMA foreign_keys = ON;



DROP TABLE IF EXISTS devis_objets;
DROP TABLE IF EXISTS devis;
DROP TABLE IF EXISTS box;
DROP TABLE IF EXISTS objets;
DROP TABLE IF EXISTS pieces;



CREATE TABLE pieces (
    id    INTEGER PRIMARY KEY AUTOINCREMENT,
    slug  TEXT NOT NULL UNIQUE
);

CREATE TABLE objets (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    piece_id    INTEGER NOT NULL,
    nom         TEXT NOT NULL,
    longueur_cm  REAL NOT NULL,
    largeur_cm   REAL NOT NULL,
    hauteur_cm   REAL NOT NULL,
    FOREIGN KEY (piece_id) REFERENCES pieces(id)
);


CREATE TABLE box (
    id            INTEGER PRIMARY KEY AUTOINCREMENT,
    nom           TEXT NOT NULL,
    capacite_m3   REAL NOT NULL UNIQUE,
    prix_mensuel  REAL NOT NULL,
    description   TEXT,
    image         TEXT
);


CREATE TABLE devis (
    id                  INTEGER PRIMARY KEY AUTOINCREMENT,
    nom                 TEXT NOT NULL,
    email               TEXT NOT NULL,
    telephone           TEXT,
    date_debut          TEXT NOT NULL,
    duree_mois          INTEGER NOT NULL,
    volume        		REAL NOT NULL,
    box_id              INTEGER,
    prix_mensuel_devis  REAL,
    FOREIGN KEY (box_id) REFERENCES box(id)
);


CREATE TABLE devis_objets (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    devis_id    INTEGER NOT NULL,
    objet_id    INTEGER,
    quantite    INTEGER NOT NULL DEFAULT 1,
    nom         TEXT NOT NULL,
    longueur_cm  REAL NOT NULL,
    largeur_cm   REAL NOT NULL,
    hauteur_cm   REAL NOT NULL,
    UNIQUE (devis_id, objet_id),
    FOREIGN KEY (devis_id) REFERENCES devis(id) ON DELETE CASCADE,
    FOREIGN KEY (objet_id) REFERENCES objets(id) ON DELETE SET NULL
);



INSERT INTO pieces (id, slug) VALUES
(1, 'salon'),
(2, 'chambre'),
(3, 'cuisine'),
(4, 'cartons'),
(5, 'bureau');


INSERT INTO objets (id, piece_id, nom, longueur_cm, largeur_cm, hauteur_cm) VALUES
(1,  4, 'carton', 50, 30, 30),
(2,  3, 'frigo', 65, 60, 170),
(3,  1, 'canapé', 200, 90, 85),
(4,  3, 'chaise', 45, 45, 85),
(5,  2, 'armoire', 55, 100, 200),
(6,  3, 'table', 160, 90, 75),
(7,  1, 'lampe', 25, 25, 45),
(8,  2, 'lit', 200, 150, 45),
(9,  2, 'table de nuit', 35, 40, 50),
(10, 5, 'bureau', 120, 60, 75),
-- Salon (+4)
(11, 1, 'fauteuil',          85,  85,  90),
(12, 1, 'table basse',      100,  55,  45),
(13, 1, 'meuble TV',        150,  40,  50),
(14, 1, 'bibliothèque',      80,  30, 190),

-- Chambre (+3)
(15, 2, 'commode',          100,  45,  85),
(16, 2, 'matelas 140x190',  190, 140,  25),
(17, 2, 'lit simple',       190,  90,  50),

-- Cuisine (+3)
(18, 3, 'lave-linge',        60,  60,  85),
(19, 3, 'micro-ondes',       50,  40,  30),
(20, 3, 'buffet',           120,  40,  90),

-- Cartons (+5)
(21, 4, 'grand carton',      60,  40,  60),
(22, 4, 'carton livres',     40,  30,  30),
(23, 4, 'carton penderie',   55,  50, 110),
(24, 4, 'carton vaisselle',  40,  40,  40),
(25, 4, 'petit carton',      30,  20,  20),

-- Bureau (+5)
(26, 5, 'chaise de bureau',  60,  60, 100),
(27, 5, 'caisson',           40,  55,  60),
(28, 5, 'étagère',          100,  40, 180),
(29, 5, 'écran',             60,  20,  45),
(30, 5, 'imprimante',        45,  40,  25);


INSERT INTO box (id, nom, capacite_m3, prix_mensuel) VALUES
(1, 'Box S',  9.00,  59.00),
(2, 'Box M', 15.00,  89.00),
(3, 'Box L', 20.00, 119.00);

-- Devis (volumes recalculés à partir des lignes ci-dessous)
INSERT INTO devis (id, nom, email, telephone, date_debut, duree_mois, volume, box_id, prix_mensuel_devis) VALUES
(1, 'Sophie Martin', 'sophie.martin@example.com', '0612345678', '2027-01-04', 3,  9.76, 2,  89.00),
(2, 'Lucas Bernard', 'lucas.bernard@example.com',  '0623456789', '2027-06-15', 3,  4.27, 1,  59.00),
(3, 'Menuiserie Dupont', 'contact@dupont-menuiserie.example', '0322123456', '2027-01-11', 12, 15.17, 3, 119.00),
(4, 'Claire Lefèvre', 'claire.lefevre@example.com', '0634567890', '2027-02-01', 6, 16.00, 3, 119.00),
(5, 'Thomas Roussel', 'thomas.roussel@example.com', '0645678901', '2027-03-01', 2, 24.18, NULL, NULL);

-- Lignes de devis (instantané : nom + dimensions copiés)
INSERT INTO devis_objets (devis_id, objet_id, quantite, nom, longueur_cm, largeur_cm, hauteur_cm) VALUES
-- Devis 1 : Sophie
(1, 3,  1, 'canapé',        200, 90, 85),
(1, 8,  1, 'lit',           200, 50, 45),
(1, 5,  1, 'armoire',       55, 100, 200),
(1, 1, 20, 'carton',        50, 30, 30),
(1, 6,  1, 'table',         160, 90, 75),
(1, 4,  4, 'chaise',        45, 45, 85),
(1, 9,  2, 'table de nuit', 35, 40, 50),
(1, 2,  1, 'frigo',         65, 60, 170),
(1, 7,  2, 'lampe',         25, 25, 45),

-- Devis 2 : Lucas 
(2, 8,  1, 'lit',           200, 150, 45),
(2, 1, 25, 'carton',        50, 30, 30),
(2, 10, 1, 'bureau',        120, 60, 75),
(2, 4,  1, 'chaise',        45, 45, 85),
(2, 7,  1, 'lampe',         25, 25, 45),
(2, 9,  1, 'table de nuit', 35, 40, 50),

-- Devis 3 : Menuiserie Dupont 
(3, 6,  3, 'table',         160, 90, 75),
(3, 5,  3, 'armoire',       55, 100, 200),
(3, 1, 60, 'carton',        50, 30, 30),
(3, 10, 2, 'bureau',        120, 60, 75),
(3, 4,  4, 'chaise',        45, 45, 85),
(3, 2,  1, 'frigo',         65, 60, 170),

-- Devis 4 : Claire 
(4, 3,  2, 'canapé',        200, 90, 85),
(4, 5,  2, 'armoire',       55, 100, 200),
(4, 8,  2, 'lit',           200, 150, 45),
(4, 9,  2, 'table de nuit', 35, 40, 50),
(4, 6,  1, 'table',         160, 90, 75),
(4, 4,  6, 'chaise',        45, 45, 85),
(4, 1, 30, 'carton',        50, 30, 30),
(4, 7,  3, 'lampe',         25, 25, 45),
(4, 2,  1, 'frigo',         65, 60, 170),

-- Devis 5 : Thomas 
(5, 3,  2, 'canapé',        200, 90, 85),
(5, 8,  3, 'lit',           200, 150, 45),
(5, 5,  3, 'armoire',       55, 100, 200),
(5, 6,  2, 'table',         160, 90, 75),
(5, 4,  8, 'chaise',        45, 45, 85),
(5, 1, 50, 'carton',        50, 30, 30),
(5, 2,  2, 'frigo',         65, 60, 170),
(5, 10, 2, 'bureau',        120, 60, 75);
