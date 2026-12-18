<?php
/*
 * AJOUT 3D (équipe 3D) : la page d'accueil devient le configurateur 3D.
 * Ce bloc est ajouté en haut du fichier. Le code du dev en dessous n'est pas modifié :
 * - la liste et le panier restent écrits par ObjectsController::list(). configurateur.css
 *   les cache à l'écran, et configurateur.js les lit pour retrouver le panier en session
 *   et l'id de chaque objet ;
 * - les ajouts et les retraits faits dans la 3D passent toujours par ?page=add et ?page=remove ;
 * - le bouton « Voir ma box et le prix » mène à ?page=box, comme le lien « Voir le chargement » ;
 * - le « ?v=… » après le CSS et le JS oblige le navigateur à reprendre la dernière version
 *   au lieu de celle gardée en mémoire : à augmenter à chaque modification de ces fichiers ;
 * - configurateur.css est fabriqué par Sass à partir de assets/scss/configurateur.scss
 *   (la charte commune est dans assets/scss/_variables.scss) : on modifie le SCSS, pas le CSS.
 */
?>
<link rel="stylesheet" href="assets/css/configurateur.css?v=11">
<?php /* les polices (Adobe Fonts et Figtree) sont chargées par templates/default.php, pour toutes les pages */ ?>
<!-- Three.js et GSAP chargés depuis Internet -->
<script type="importmap">
    {
        "imports": {
            "three": "https://cdn.jsdelivr.net/npm/three@0.187.0/build/three.module.js",
            "three/addons/": "https://cdn.jsdelivr.net/npm/three@0.187.0/examples/jsm/",
            "gsap": "https://cdn.jsdelivr.net/npm/gsap@3.15.1/index.js"
        }
    }
</script>
<div class="page intro nuit">
    <div id="app">
        <button id="ouvrir">Configurer ma box</button>
    </div>
    <!-- l'aide pour zoomer : à la souris sur ordi, en pinçant sur un écran tactile -->
    <p id="aide"><span class="aide-souris">Ctrl + molette pour zoomer</span><span class="aide-tactile">Pincer pour zoomer</span></p>
    <aside id="panneau">
        <!-- sur téléphone : la poignée du tiroir (on la touche ou on la fait glisser pour remonter le panneau) -->
        <button id="poignee" type="button" aria-label="Agrandir le panneau" aria-expanded="false"></button>
        <div class="panneau-haut">
            <h2 id="titre-box">Votre box <span id="taille-box">9</span> m³</h2>

            <!-- le choix de la box -->
            <div id="choix-box">
                <button data-box="9" aria-pressed="true">9 m³</button>
                <button data-box="15" aria-pressed="false">15 m³</button>
                <button data-box="20" aria-pressed="false">20 m³</button>
            </div>

            <!-- la jauge de remplissage -->
            <div class="jauge"><div id="jauge-remplie"></div></div>
            <p id="jauge-texte">Espace utilisé : 0 %</p>

            <p id="message">Cliquez ou glissez un objet dans la box.</p>
            <a id="voir-box" href="?page=box">Voir ma box et le prix</a>
        </div>
        <div class="panneau-bas">
            <!-- ce qu'il y a dans la box -->
            <h2>Dans la box</h2>
            <ul id="contenu"></ul>
            <button id="vider">Vider la box</button>

            <!-- le catalogue -->
            <h2>Ajouter un objet</h2>
            <div id="catalogue"></div>
        </div>
    </aside>
</div>
<script type="module" src="assets/js/configurateur.js?v=7"></script>
<?php /* FIN DE L'AJOUT 3D. En dessous, le code du dev, inchangé. */ ?>
<div class="Library">
    <?php foreach ($objectsByCategory as $categoryName => $objects): ?>
        <section class="library__room">
            <h2 class="library__title"><?= htmlspecialchars($categoryName) ?></h2>
            <?php if(empty($objects)): ?>
                <p class="library__empty">Votre pièce est sans objets</p>
            <?php else: ?>
                <ul class="livrary__list">
                    <?php foreach ($objects as $object): ?>
                        <li class="library__item">
                            <span class="library__name"><?= htmlspecialchars($object['name'])?></span>
                            <span class="library__dimensions">(Longueur <?= $object['length_cm'] ?>cm x largeur <?= $object['width_cm'] ?>cm x hauteur <?= $object['height_cm'] ?>cm)</span>
                            <a class="library__action library__action--add" href="?page=add&id=<?= $object['id'] ?>">Ajouter</a>
                            <a class="library__action library__action--remove" href="?page=remove&id=<?= $object['id'] ?>">Retirer</a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?> 
        </section>
        <?php endforeach; ?>    

    <aside class="cart">
        <h2 class="cart_title">Mon chargement</h2>

        <?php if (empty($cart)): ?>
            <p class="cart_empty">Aucun objet pour l'instant.</p>
        <?php else: ?>
            <ul class="cart__list">
                <?php foreach ($cart as $line): ?>
                    <li class="cart__item"><?= htmlspecialchars($line['name']) ?> x<?= $line['quantity'] ?></li>
                <?php endforeach; ?>
            </ul>

             <p class="cart__volume">Volume estimé : <?= round($volume, 2) ?> m³</p>

            <?php if ($capacity > 0): ?>
                <progress class="cart__progress" value="<?= round($volume, 2) ?>" max="<?= $capacity ?>"></progress>
                <p class="cart__capacity"><?= round($volume, 2) ?> / <?= $capacity ?> m³ de box</p>
            <?php else: ?>
                <p class="cart__capacity">Trop volumineux pour deux box: Contactez-nous.</p>
            <?php endif; ?>
            <a class="cart__link" href="?page=box">Voir le chargement</a>
        <?php endif; ?>
    </aside>
</div>
