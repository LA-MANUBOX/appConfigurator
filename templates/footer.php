<?php
/*
 * AJOUT (équipe 3D) : le footer du site WordPress, repris pour le configurateur.
 * Il est appelé à la fin de templates/default.php : il s'affiche donc sur toutes les pages.
 * Son style est dans assets/scss/_footer.scss (compilé dans assets/css/site.css).
 */
?>
<footer class="site-footer">
    <div class="site-footer__brand">
        <img class="site-footer__logo" src="assets/img/logo-rose.png" alt="Manubox" width="72" height="67">
        <p class="site-footer__slogan">Stockez ce qui compte vraiment</p>
    </div>
    <div class="site-footer__columns">
        <section class="site-footer__column" id="contact">
            <h2 class="site-footer__title">Contacts</h2>
            <p><a href="tel:+33837461897">08 37 46 18 97</a></p>
            <p>Instagram / LinkedIn : Manubox</p>
            <p>Mail : <a href="mailto:contact-lamanubox@gmail.com">contact-lamanubox@gmail.com</a></p>
        </section>
        <section class="site-footer__column">
            <h2 class="site-footer__title">Horaires</h2>
            <p>L/M/J : 8h30 – 12h30 / 13h30 – 16h</p>
            <p>Mr/V : 10h30 – 12h30 / 14h – 15h</p>
        </section>
        <section class="site-footer__column">
            <h2 class="site-footer__title">Adresse</h2>
            <p>666 laSuperRueDesEnfers</p>
            <p>80620, Tartare City</p>
        </section>
    </div>
</footer>
