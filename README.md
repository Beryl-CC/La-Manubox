# La Manubox : Configurateur de box de stockage

> Workshop B2 : Projet Studio, La Manu

Application web développée en PHP permettant à un utilisateur de composer
sa box de stockage, de visualiser le volume et le prix en temps réel, puis
de générer un devis.

---

## Sommaire

1. [Fonctionnalités](#fonctionnalités)
2. [Technologies](#technologies)
3. [Prérequis](#prérequis)
4. [Installation](#installation)
5. [Base de données](#base-de-données)
6. [Structure du projet](#structure-du-projet)
7. [Équipe](#équipe)

---

## Fonctionnalités

- Sélection d'une box et ajout d'objets à stocker
- Calcul en temps réel du volume et du tarif
- Génération et confirmation d'un devis
- Page de remerciement après validation

## Technologies

| Domaine          | Outil                    |
| ---------------- | ------------------------ |
| Back-end         | PHP 8.x                  |
| Base de données  | SQLite (via PDO)         |
| Front-end        | HTML5, SCSS              |
| Dépendances      | Composer                 |
| Versionnement    | Git    


## Prérequis

- PHP 8.x avec l'extension `pdo_sqlite` activée
- [Composer](https://getcomposer.org/)
- Git

## Installation

1. **Cloner le dépôt**

   ```bash
   git clone <url-du-depot>
   cd <nom-du-dossier>
   ```

2. **Installer les dépendances**

   ```bash
   composer install
   ```

3. **Vérifier la configuration** dans `config.php`

4. **Lancer le serveur de développement**

   ```bash
   php -S localhost:8000
   ```


   4.1 **Compiler les styles SCSS** (si besoin)

   ```bash
   sass assets/scss/main.scss assets/css/main.css
   ```

5. **Ouvrir l'application** : http://localhost:8000

## Base de données

Le projet utilise **SQLite** : la base est contenue dans un simple fichier,
`src/database/database.sqlite`. Aucun serveur de base de données n'est à
installer. La connexion est gérée par `src/database/database.php`.

## Structure du projet

```
.
├── assets/
│   ├── scss/             # Sources SCSS
│   ├── css/              # CSS compilé
│   └── img/              # Images
├── src/
│   ├── database/         # Accès à la base de données
│   ├── Model/            # Classes métier
│   │   ├── Box.php
│   │   ├── Objet.php
│   │   ├── Calculate.php
│   │   └── Devis.php
│   └── templates/
│       └── default.php   # Template de page
├── config.php            # Configuration de l'application
├── index.php             # Page d'accueil / configurateur
├── reelTime.php          # Calcul en temps réel
├── confirmDevis.php      # Validation du devis
├── merci.php             # Page de confirmation
└── composer.json         # Dépendances PHP
```

## Équipe

| Nom            | Rôle                  |
| -------------- | --------------------- |
| Béryl Cuvillier   | Développement back-end|
| Corentin Lestic   | Développement front   |

---

*Projet réalisé dans le cadre du Project Studios B2 à La Manu.*