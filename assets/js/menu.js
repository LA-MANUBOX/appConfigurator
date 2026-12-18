// AJOUT (équipe 3D) : ouvre et ferme le menu burger (le HTML est dans templates/header.php)
// - le burger ouvre le menu ; la croix, le voile sombre et la touche Échap le ferment
// - pendant que le menu est ouvert, la page derrière ne défile pas et la touche Tab reste dans le menu
const burger = document.querySelector('.site-header__burger');
const menu = document.querySelector('#menu');

if (burger && menu) {
  const croix = menu.querySelector('.menu__fermer');
  let minuterie;

  function ouvrirMenu() {
    clearTimeout(minuterie);
    menu.hidden = false;
    // lire une taille oblige le navigateur à afficher le menu tout de suite : l'animation d'entrée part alors bien
    void menu.offsetWidth;
    menu.classList.add('menu--ouvert');
    burger.setAttribute('aria-expanded', 'true');
    document.documentElement.classList.add('menu-ouvert');
    croix.focus();
  }

  function fermerMenu() {
    menu.classList.remove('menu--ouvert');
    burger.setAttribute('aria-expanded', 'false');
    document.documentElement.classList.remove('menu-ouvert');
    burger.focus({ preventScroll: true });
    // on cache le menu à la fin de son animation de sortie (0,35 s)
    minuterie = setTimeout(() => { menu.hidden = true; }, 350);
  }

  burger.addEventListener('click', ouvrirMenu);
  menu.querySelectorAll('[data-fermer-menu]').forEach((el) => el.addEventListener('click', fermerMenu));
  // « Contact » descend au footer de la page : on ferme le menu pour le voir
  menu.querySelectorAll('a[href^="#"]').forEach((lien) => lien.addEventListener('click', fermerMenu));

  document.addEventListener('keydown', (e) => {
    if (menu.hidden) return;
    if (e.key === 'Escape') fermerMenu();
    if (e.key === 'Tab') {
      const elements = [...menu.querySelectorAll('a[href], button')];
      const premier = elements[0];
      const dernier = elements[elements.length - 1];
      if (e.shiftKey && document.activeElement === premier) { e.preventDefault(); dernier.focus(); }
      else if (!e.shiftKey && document.activeElement === dernier) { e.preventDefault(); premier.focus(); }
    }
  });
}
