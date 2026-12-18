<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title)?></title>
    <link rel="stylesheet" href="/">
    <?php /* AJOUT (équipe 3D) : les polices de la charte (Adobe Fonts et Figtree) et site.css (header, footer et pages du dev), pour toutes les pages.
             site.css est fabriqué par Sass à partir de assets/scss/site.scss : augmenter le « ?v=… » à chaque modification. */ ?>
    <link rel="stylesheet" href="https://use.typekit.net/rxk7daj.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600&display=swap">
    <link rel="stylesheet" href="assets/css/site.css?v=7">
    <?php /* AJOUT (équipe 3D) : ouvre et ferme le menu burger du header */ ?>
    <script src="assets/js/menu.js?v=2" defer></script>
    
</head>
<body>
    <?php /* AJOUT (équipe 3D) : le header de la maquette, sur toutes les pages (templates/header.php). */ ?>
    <?php require __DIR__ . '/header.php'; ?>
    <main class="site-main">
        <h1 class="site-main__title"><?= htmlspecialchars($heading) ?></h1>
        <?= $main ?>
    </main>
    <?php /* AJOUT (équipe 3D) : le footer du site WordPress, sur toutes les pages (templates/footer.php). */ ?>
    <?php require __DIR__ . '/footer.php'; ?>
</body>
</html>