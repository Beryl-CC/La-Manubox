<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>La Manubox</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/main.css">
</head>
<body class="page">
    <header class="site-header">
        <a class="site-header__lien" href="/index.php">
            <img class="site-header__logo" src="/assets/img/lamanu box logo.svg" alt="La Manubox">
        </a>
    </header>

    <main class="page__contenu">
        <?= $main ?>
    </main>

    <footer class="site-footer">
        <p class="site-footer__texte">La Manubox : box de stockage près d'Amiens, accessibles 7 j/7.</p>
    </footer>

    <script src="/assets/js/config.js"></script>
</body>
</html>