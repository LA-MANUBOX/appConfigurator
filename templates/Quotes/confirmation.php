<?php
/*
 * AJOUT (équipe 3D) : le récapitulatif de la maquette Figma. Les données viennent de QuotesController::show()
 * ($quote, $items, $boxes), qui les chargeait déjà sans les afficher. Le message du dev ne change pas.
 * Le style est dans assets/scss/_pages.scss (compilé dans assets/css/site.css).
 */

// le nombre d'objets, les box et le prix par mois, à partir des lignes du devis
$nbObjets = 0;
foreach ($items as $item) {
    $nbObjets += $item['quantity'];
}
$boxesTexte = [];
$prixMois = 0;
foreach ($boxes as $box) {
    $boxesTexte[] = ($box['quantity'] > 1 ? $box['quantity'] . ' × ' : '') . $box['volume_m3'] . ' m³';
    $prixMois += $box['monthly_price'] * $box['quantity'];
}
$debut = DateTime::createFromFormat('Y-m-d', $quote['start_date']);
?>
<section class="confirmation">
    <div class="confirmation__texte">
        <p class="confirmation__message">Merci <?= htmlspecialchars($quote['name']) ?>, votre demande est enregistrée.</p>

        <dl class="confirmation__recap">
            <div>
                <dt>Box</dt>
                <dd><?= htmlspecialchars(implode(' + ', $boxesTexte)) ?> · <?= str_replace('.', ',', (string) $prixMois) ?> € par mois</dd>
            </div>
            <div>
                <dt>Début</dt>
                <dd><?= $debut ? $debut->format('d/m/Y') : htmlspecialchars($quote['start_date']) ?></dd>
            </div>
            <div>
                <dt>Durée</dt>
                <dd><?= (int) $quote['duration_months'] ?> mois</dd>
            </div>
            <div>
                <dt>Objets</dt>
                <dd><?= $nbObjets ?> <?= $nbObjets > 1 ? 'objets' : 'objet' ?> · <?= number_format((float) $quote['total_volume_m3'], 2, ',', ' ') ?> m³</dd>
            </div>
        </dl>

        <p class="confirmation__actions">
            <a class="confirmation__bouton" href="?page=home">Configurer une autre box</a>
            <?php if (WORDPRESS_URL !== ''): ?>
                <a class="confirmation__bouton confirmation__bouton--site" href="<?= htmlspecialchars(WORDPRESS_URL) ?>">Retourner au site</a>
            <?php endif; ?>
        </p>
    </div>

    <?php if (!empty($boxes)): ?>
        <img class="confirmation__image" src="assets/3d/vignettes/box-<?= (int) end($boxes)['volume_m3'] ?>-fermee.webp" alt="" width="512" height="512">
    <?php endif; ?>
</section>
