<?php
/*
 * AJOUT (équipe 3D) : la mise en page de la maquette Figma : le formulaire à gauche, et à droite une card
 * avec la box et les objets ($items, $volume et $boxRecommended, ajoutés dans QuotesController::create()).
 * Le formulaire du dev (champs, noms, jeton CSRF, envoi vers ?page=quote) n'est pas modifié.
 * Le style est dans assets/scss/_pages.scss (compilé dans assets/css/site.css).
 */
?>
<section class="form-section">
    <div class="form-section__formulaire">
    <p class="form-section__intro">Vos coordonnées pour recevoir le devis de votre box</p>
    <?php foreach ($errors as $error): ?>
        <p class="form__error"><?= htmlspecialchars($error) ?></p>
    <?php endforeach; ?>
    <form class="form__body" action="?page=quote" method="post">
        <div class="form__group">
            <label class="form__label" for="name">Nom & Prénom</label>
            <input class="form__input" type="text" id="name" name="name" placeholder="" value="<?= htmlspecialchars($old['name']) ?>">
        </div>

        <div class="form__group">
            <label class="form__label" for="email">E-mail</label>
            <input class="form__input" type="email" id="email" name="email" value="<?= htmlspecialchars($old['email']) ?>" >
        </div>

        <div class="form__group">
            <label class="form__label" for="phone">Numéro de téléphone</label>
            <input class="form__input" type="tel" id="phone" name="phone" value="<?= htmlspecialchars($old['phone']) ?>">
        </div>

        <div class="form__group">
            <label class="form__label" for="start_date">Date de début</label>
            <input class="form__input" type="date" id="start_date" name="start_date"value="<?= htmlspecialchars($old['start_date']) ?>">
        </div>

        <div class="form__group">
            <label class="form__label" for="duration_months">Durée (en mois)</label>
            <input class="form__input" type="number" id="duration_months" name="duration_months" min="1" value="<?= htmlspecialchars($old['duration_months']) ?>">
        </div>
        
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
        
        <button class="form__submit" type="submit">Envoyer ma demande</button>
    </form>
    <p class="form-section__note">La liste des objets est jointe à la demande. Aucun paiement en ligne.</p>
    </div>

    <aside class="form-section__carte">
        <?php if (!empty($boxRecommended)): ?>
            <div class="form-section__carte-haut">
                <img class="form-section__image" src="assets/3d/vignettes/box-<?= $boxRecommended[0]->getVolumeM3() ?>-fermee.webp" alt="" width="110" height="110">
                <ul class="form-section__boxes">
                    <?php foreach ($boxRecommended as $box): ?>
                        <li>
                            <span class="form-section__box">Box de <?= htmlspecialchars($box->getVolumeM3()) ?> m³</span>
                            <span class="form-section__prix"><?= str_replace('.', ',', (string) $box->getMonthlyPrice()) ?> € par mois</span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <div class="form-section__objets">
            <h2 class="form-section__objets-titre">Objets dans la box</h2>
            <ul class="form-section__liste">
                <?php foreach ($items as $item): ?>
                    <li>
                        <span><?= htmlspecialchars($item->getObject()->getName()) ?><?= $item->getQuantity() > 1 ? ' × ' . $item->getQuantity() : '' ?></span>
                        <span class="form-section__volume"><?= number_format($item->calculateVolume(), 2, ',', ' ') ?> m³</span>
                    </li>
                <?php endforeach; ?>
                <li class="form-section__total">
                    <span>Total (marge comprise)</span>
                    <span class="form-section__volume"><?= number_format($volume, 2, ',', ' ') ?> m³</span>
                </li>
            </ul>
        </div>

        <p><a class="recommendation__goback" href="?page=box">Revenir au chargement</a></p>
    </aside>
</section>