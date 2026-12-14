<?php foreach ($objectsByCategory as $categoryName => $objects): ?>
    <section>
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
    </section>
    <?php endforeach; ?>    
    <div>
        <ul>
            <li><a href="?page=box">Voir le chargement</a>
</li>
        </ul>
    </div>