<section class="form-section">
    <?php foreach ($errors as $error): ?>
        <p><?= htmlspecialchars($error) ?></p>
    <?php endforeach; ?>
    <form action="?page=quote" method="post">
        <div class="form-group">
            <label for="name">Nom & Prénom</label>
            <input type="text" id="name" name="name" placeholder="" value="<?= htmlspecialchars($old['name']) ?>">
        </div>

        <div class="form-group">
            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($old['email']) ?>" >
        </div>

        <div class="form-group">
            <label for="phone">Numéro de téléphone</label>
            <input type="tel" id="phone" name="phone" value="<?= htmlspecialchars($old['phone']) ?>">
        </div>

        <div class="form-group">
            <label for="start_date">Date de début</label>
            <input type="date" id="start_date" name="start_date"value="<?= htmlspecialchars($old['start_date']) ?>">
        </div>

        <div class="form-group">
            <label for="duration_months">Durée (en mois)</label>
            <input type="number" id="duration_months" name="duration_months" min="1" value="<?= htmlspecialchars($old['duration_months']) ?>">
        </div>
        
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
        
        <button type="submit">Envoyer ma demande</button>
    </form>
</section>