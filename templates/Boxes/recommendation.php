<ul>
    <?php foreach ($items as $item): ?>
        <li>
            <?= htmlspecialchars($item->getObject()->getName()) ?> x<?= $item->getQuantity() ?> (<?= round($item->calculateVolume(), 2) ?> m³)
            <a href="?page=remove&id=<?= $item->getObject()->getId() ?>">Supprimer</a>
        </li>
    <?php endforeach; ?>
</ul>

<p>Volume estimé : <?= round($volume, 2) ?> m³</p>

<?php if ($isEmpty): ?>
    <p>Votre chargement est vide.</p>
<?php elseif (empty($boxRecommended)): ?>
    <p>Votre chargement est trop volumineux pour deux box.</p>
<?php else: ?>
    <ul>
        <?php foreach ($boxRecommended as $box): ?>
            <li>Box de <?= htmlspecialchars($box->getVolumeM3()) ?> m³ à <?= htmlspecialchars($box->getMonthlyPrice()) ?>€ par mois</li>
        <?php endforeach; ?>
    </ul>

    <a href="?page=quote">Demander un devis</a>
<?php endif; ?>

<p><a href="?page=home">Continuer mes achats</a></p>