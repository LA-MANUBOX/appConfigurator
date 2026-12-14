<p>Volume estimé : <?= round($volume, 2) ?> m³</p>

<?php if(empty($boxRecommended)): ?>
    <p>Votre chargement est trop volumineux pour deux box.</p>
<?php else: ?>
    <ul>
        <?php foreach ($boxRecommended as $box): ?>
            <li>Box de <?= $box->getVolumeM3() ?> m³ à <?= $box->getMonthlyPrice() ?>€ par mois</li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>