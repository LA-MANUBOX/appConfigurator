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
