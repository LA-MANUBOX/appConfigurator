<?php
/*
 * AJOUT (équipe 3D) : le header de la maquette Figma (logo, « ManuBox », menu burger) et le menu qu'ouvre le burger,
 * refait d'après celui du site WordPress.
 * Il est appelé au début de templates/default.php, sur toutes les pages (la page 3D comprise).
 * Les adresses du menu sont dans config/config.php. Un lien sans adresse s'affiche quand même mais ne mène nulle part,
 * en attendant les adresses du WordPress ; un réseau sans adresse n'est pas affiché.
 * Style : assets/scss/_header.scss et _menu.scss (compilés dans assets/css/site.css). Ouverture : assets/js/menu.js.
 */

// les liens du menu : [texte, adresse (vide = pas encore d'adresse), page actuelle ?]
$menuLiens = [
    ['Accueil', WORDPRESS_URL, false],
    ['Configurateur', '?page=home', true],
    ['Contact', MENU_CONTACT_URL !== '' ? MENU_CONTACT_URL : '#contact', false],
    ['Politique de confidentialité', MENU_CONFIDENTIALITE_URL, false],
];

// les icônes des réseaux (cercle noir, dessin blanc)
$menuIcones = [
    'Facebook' => '<path d="M13.4 20v-6.6h2.2l.4-2.6h-2.6V9.2c0-.8.2-1.3 1.3-1.3H16V5.6c-.2 0-1-.1-2-.1-2 0-3.3 1.2-3.3 3.4v1.9H8.5v2.6h2.2V20z" fill="#fff"/>',
    'X' => '<path d="M7 6.5h3l7 11h-3z" fill="#fff"/><path d="M16.6 6.5 7.4 17.5" stroke="#fff" stroke-width="1.4" stroke-linecap="round"/>',
    'YouTube' => '<rect x="5" y="7.5" width="14" height="9" rx="2.6" fill="#fff"/><path d="M10.6 9.9v4.2l3.6-2.1z" fill="#262626"/>',
];
?>
<header class="site-header">
    <a class="site-header__logo" href="?page=home">
        <img src="assets/img/logo-noir.png" alt="Manubox : retour au configurateur" width="50" height="46">
    </a>
    <p class="site-header__name">ManuBox</p>
    <button class="site-header__burger" type="button" aria-label="Ouvrir le menu" aria-expanded="false" aria-controls="menu">
        <svg width="39" height="39" viewBox="0 0 39 39" fill="none" aria-hidden="true">
            <path d="M4.42 8.43H34.58M4.42 19.4H34.58M4.42 30.57H34.58" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
        </svg>
    </button>
</header>

<div class="menu" id="menu" role="dialog" aria-modal="true" aria-label="Menu" hidden>
    <div class="menu__fond" data-fermer-menu></div>
    <nav class="menu__panneau" aria-label="Menu principal">
        <button class="menu__fermer" type="button" aria-label="Fermer le menu" data-fermer-menu>
            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                <path d="M3 3l14 14M17 3 3 17" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
            </svg>
        </button>

        <a class="menu__marque" href="<?= htmlspecialchars(WORDPRESS_URL !== '' ? WORDPRESS_URL : '?page=home') ?>">
            <img src="assets/img/logo-noir.png" alt="" width="34" height="32">
            <span>MANUBOX</span>
        </a>

        <ul class="menu__liens">
            <?php foreach ($menuLiens as [$texte, $adresse, $actuel]): ?>
                <?php if ($adresse !== ''): ?>
                    <li><a href="<?= htmlspecialchars($adresse) ?>"<?= $actuel ? ' aria-current="page"' : '' ?>><?= htmlspecialchars($texte) ?></a></li>
                <?php else: ?>
                    <?php /* pas encore d'adresse : un lien sans « href », qui s'affiche mais ne mène nulle part */ ?>
                    <li><a><?= htmlspecialchars($texte) ?></a></li>
                <?php endif; ?>
            <?php endforeach; ?>
        </ul>

        <ul class="menu__reseaux">
            <?php foreach (MENU_RESEAUX as $reseau => $adresse): ?>
                <?php if ($adresse !== '' && isset($menuIcones[$reseau])): ?>
                    <li>
                        <a href="<?= htmlspecialchars($adresse) ?>" aria-label="Manubox sur <?= htmlspecialchars($reseau) ?>" target="_blank" rel="noopener">
                            <svg width="24" height="24" viewBox="0 0 24 24" aria-hidden="true"><?= $menuIcones[$reseau] ?></svg>
                        </a>
                    </li>
                <?php endif; ?>
            <?php endforeach; ?>
        </ul>
    </nav>
</div>
