<section class="form-section">
    <form action="?page=quote" method="post">
        <div class="form-group">
            <label for="name">Nom & Prénom</label>
            <input type="text" id="name" name="name" placeholder="Ex: Eloan Anscutter" required>
        </div>

        <div class="form-group">
            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" required>
        </div>

        <div class="form-group">
            <label for="phone">Numéro de téléphone</label>
            <input type="tel" id="phone" name="phone" required>
        </div>

        <div class="form-group">
            <label for="start_date">Date de début</label>
            <input type="date" id="start_date" name="start_date" required>
        </div>

        <div class="form-group">
            <label for="duration_months">Durée (en mois)</label>
            <input type="number" id="duration_months" name="duration_months" min="1" required>
        </div>

        <button type="submit">Envoyer ma demande</button>
    </form>
</section>