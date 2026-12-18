<?php
/*
 * AJOUT (équipe 3D) : la mise en page de la maquette Figma (vignettes, total avec jauge, card « Box recommandée »).
 * Les données et les liens du dev ne changent pas : $items, $volume, $boxRecommended, $isEmpty,
 * ?page=remove, ?page=quote et ?page=home. Seul l'affichage est réorganisé.
 * Le style est dans assets/scss/_pages.scss (compilé dans assets/css/site.css).
 */

// pour la jauge : la place totale des box recommandées, et la part occupée par le chargement
$capacite = 0;
foreach ($boxRecommended as $box) {
    $capacite += $box->getVolumeM3();
}
$remplissage = $capacite > 0 ? min(100, round($volume / $capacite * 100)) : 0;
?>
<section class="recommendation">
    <div class="recommendation__chargement">
        <ul class="recommendation__list">
            <?php foreach ($items as $item): ?>
                <li class="recommendation__item">
                    <span class="recommendation__vignette">
                        <?php if ($item->getObject()->getImage()): ?>
                            <img src="assets/3d/vignettes/<?= htmlspecialchars($item->getObject()->getImage()) ?>" alt="" width="44" height="44">
                        <?php endif; ?>
                    </span>
                    <span class="recommendation__name"><?= htmlspecialchars($item->getObject()->getName()) ?></span>
                    <span class="recommendation__quantity">× <?= $item->getQuantity() ?></span>
                    <span class="recommendation__item-volume"><?= number_format($item->calculateVolume(), 2, ',', ' ') ?> m³</span>
                    <a class="recommendation__remove" href="?page=remove&id=<?= $item->getObject()->getId() ?>">Supprimer</a>
                </li>
            <?php endforeach; ?>
        </ul>

        <div class="recommendation__total">
            <p class="recommendation__volume">Volume estimé <strong><?= number_format($volume, 2, ',', ' ') ?> m³</strong></p>
            <?php if (!empty($boxRecommended)): ?>
                <div class="recommendation__jauge" role="img" aria-label="Box remplie à <?= $remplissage ?> %">
                    <div class="recommendation__jauge-remplie" style="width: <?= $remplissage ?>%"></div>
                </div>
            <?php endif; ?>
            <?php if (!$isEmpty): ?>
                <p class="recommendation__marge">Le volume compte <?= round((FILL_COEFFICIENT - 1) * 100) ?> % de marge pour bien ranger.</p>
            <?php endif; ?>
        </div>

        <p><a class="recommendation__goback" href="?page=home">Continuer mes achats</a></p>
    </div>

    <aside class="recommendation__carte">
        <?php if ($isEmpty): ?>
            <p class="recommendation__message">Votre chargement est vide.</p>
        <?php elseif (empty($boxRecommended)): ?>
            <p class="recommendation__message">Votre chargement est trop volumineux pour deux box. Contactez-nous pour une solution sur mesure.</p>
            <a class="recommendation__cta" href="#contact">Nous contacter</a>
        <?php else: ?>
            <div class="recommendation__carte-haut">
                <h2 class="recommendation__carte-titre"><?= count($boxRecommended) > 1 ? 'Box recommandées' : 'Box recommandée' ?></h2>
                <img class="recommendation__image" src="assets/3d/vignettes/box-<?= $boxRecommended[0]->getVolumeM3() ?>-fermee.webp" alt="" width="280" height="280">
                <ul class="recommendation__boxes">
                    <?php foreach ($boxRecommended as $box): ?>
                        <li class="recommendation__box">
                            Box de <?= htmlspecialchars($box->getVolumeM3()) ?> m³
                            <span class="recommendation__prix"><strong><?= str_replace('.', ',', (string) $box->getMonthlyPrice()) ?> €</strong> par mois</span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <a class="recommendation__cta" href="?page=quote">Demander un devis</a>
            <p class="recommendation__sans-paiement">Sans paiement en ligne</p>
        <?php endif; ?>
    </aside>
</section>
