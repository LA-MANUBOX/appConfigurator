<?php
//Définit la constante DOCUMENT_ROOT
define("DOCUMENT_ROOT", $_SERVER['DOCUMENT_ROOT']);

define("FILL_COEFFICIENT", 1.2);

// AJOUT (équipe 3D) : l'adresse de la landing WordPress, pour le bouton « Retourner au site » de la confirmation.
// À remplir avec l'adresse du site (par exemple http://localhost:10004/). Vide : le bouton n'est pas affiché.
define("WORDPRESS_URL", "");

// AJOUT (équipe 3D) : les adresses du menu burger, le même menu que sur le WordPress.
// Un lien sans adresse s'affiche mais ne mène nulle part ; un réseau sans adresse est caché. « Contact » renvoie au footer tant que la page du WordPress n'est pas remplie.
define("MENU_CONTACT_URL", "");
define("MENU_CONFIDENTIALITE_URL", "");
define("MENU_RESEAUX", [
    "Facebook" => "",
    "X" => "",
    "YouTube" => "",
]);
