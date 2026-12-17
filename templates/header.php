<?php
/*
 * AJOUT (équipe 3D) : le header de la maquette Figma (logo et « ManuBox »).
 * Il est appelé au début de templates/default.php. Sur la page 3D, configurateur.css le cache.
 * Le menu burger viendra plus tard : son contenu dépend du site WordPress.
 * Son style est dans assets/scss/_header.scss (compilé dans assets/css/site.css).
 */
?>
<header class="site-header">
    <a class="site-header__logo" href="?page=home">
        <img src="assets/img/logo-noir.png" alt="Manubox : retour au configurateur" width="50" height="46">
    </a>
    <p class="site-header__name">ManuBox</p>
</header>
