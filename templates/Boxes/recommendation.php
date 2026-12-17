<section class="recommendation">
    <ul class="recommendation__list">
        <?php foreach ($items as $item): ?>
            <li class="recommendation__item">
                <?= htmlspecialchars($item->getObject()->getName()) ?> x<?= $item->getQuantity() ?> (<?= round($item->calculateVolume(), 2) ?> m³)
                <a class="recommendation__remove" href="?page=remove&id=<?= $item->getObject()->getId() ?>">Supprimer</a>
            </li>
        <?php endforeach; ?>
    </ul>

    <p class="recommendation__volume">Volume estimé : <?= round($volume, 2) ?> m³</p>

    <?php if ($isEmpty): ?>
        <p class="recommendation__message">Votre chargement est vide.</p>
    <?php elseif (empty($boxRecommended)): ?>
        <p class="recommendation__message">Votre chargement est trop volumineux pour deux box. Contactez-nous pour une solution sur mesure.</p>
    <?php else: ?>
        <ul class="recommendation__boxes">
            <?php foreach ($boxRecommended as $box): ?>
                <li class="recommendation__box">Box de <?= htmlspecialchars($box->getVolumeM3()) ?> m³ à <?= htmlspecialchars($box->getMonthlyPrice()) ?>€ par mois</li>
            <?php endforeach; ?>
        </ul>

        <a class="recommendation__cta" href="?page=quote">Demander un devis</a>
    <?php endif; ?>

    <p><a class="recommendation__goback" href="?page=home">Continuer mes achats</a></p>
</section>