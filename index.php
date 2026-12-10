<?php

require __DIR__ . '/model/DataBase.php'; 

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
            <?php var_dump($objets); ?>
        </section>
    </main>

    <footer>

    </footer>
</body>
</html>