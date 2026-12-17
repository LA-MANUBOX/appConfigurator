<?php
/*
 * AJOUT (équipe 3D) : le header de la maquette Figma (logo, « ManuBox » et l'icône du menu burger).
 * Il est appelé au début de templates/default.php, sur toutes les pages (la page 3D comprise).
 * Le burger n'ouvre encore rien : son menu dépend du site WordPress, il sera branché plus tard.
 * Son style est dans assets/scss/_header.scss (compilé dans assets/css/site.css).
 */
?>
<header class="site-header">
    <a class="site-header__logo" href="?page=home">
        <img src="assets/img/logo-noir.png" alt="Manubox : retour au configurateur" width="50" height="46">
    </a>
    <p class="site-header__name">ManuBox</p>
    <button class="site-header__burger" type="button" aria-label="Menu" aria-expanded="false">
        <svg width="39" height="39" viewBox="0 0 39 39" fill="none" aria-hidden="true">
            <path d="M4.42 8.43H34.58M4.42 19.4H34.58M4.42 30.57H34.58" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
        </svg>
    </button>
</header>
