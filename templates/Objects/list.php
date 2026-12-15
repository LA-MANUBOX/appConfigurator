<div class="Library">
    <?php foreach ($objectsByCategory as $categoryName => $objects): ?>
        <div class="library__objects">
            <h2><?= htmlspecialchars($categoryName) ?></h2>
            <?php if(empty($objects)): ?>
                <p>Votre pièce est sans objets</p>
            <?php else: ?>
                <ul>
                    <?php foreach ($objects as $object): ?>
                    <li><?= htmlspecialchars($object['name'])?> (Longueur <?= $object['length_cm'] ?>cm x largeur <?= $object['width_cm'] ?>cm x hauteur <?= $object['height_cm'] ?>cm)</li>
                    <a href="?page=add&id=<?= $object['id'] ?>">Ajouter</a>
                    <a href="?page=remove&id=<?= $object['id'] ?>">Retirer</a>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?> 
        </div>
        <?php endforeach; ?>    

    <aside class="cart">
        <h2>Mon chargement</h2>

        <?php if (empty($cart)): ?>
            <p>Aucun objet pour l'instant.</p>
        <?php else: ?>
            <ul>
                <?php foreach ($cart as $line): ?>
                    <li><?= htmlspecialchars($line['name']) ?> x<?= $line['quantity'] ?></li>
                <?php endforeach; ?>
            </ul>

             <p>Volume estimé : <?= round($volume, 2) ?> m³</p>

            <?php if ($capacity > 0): ?>
                <progress value="<?= round($volume, 2) ?>" max="<?= $capacity ?>"></progress>
                <p><?= round($volume, 2) ?> / <?= $capacity ?> m³ de box</p>
            <?php else: ?>
                <p>Trop volumineux pour deux box.</p>
            <?php endif; ?>
            <a href="?page=box">Voir le chargement</a>
        <?php endif; ?>
    </aside>
</div>
                