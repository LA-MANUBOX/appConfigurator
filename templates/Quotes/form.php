<section class="form-section">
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
     <p><a class="recommendation__goback" href="?page=box">Revenir au chargement</a></p>
</section>