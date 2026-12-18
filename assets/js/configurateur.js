import * as THREE from 'three';
import { GLTFLoader } from 'three/addons/loaders/GLTFLoader.js';
import { OrbitControls } from 'three/addons/controls/OrbitControls.js';
import { gsap } from 'gsap';

// 1. La scène, la caméra et le rendu, sur tout l'écran (#app), avec un fond transparent
const zone = document.querySelector('#app');
const scene = new THREE.Scene();

const camera = new THREE.PerspectiveCamera(35, 1, 0.1, 100);

const renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true });
renderer.setPixelRatio(Math.min(devicePixelRatio, 2));
renderer.shadowMap.enabled = true;
zone.appendChild(renderer.domElement);

// sur ordi, la 3D est décalée vers la gauche pour laisser la place au panneau à droite ;
// sur téléphone et tablette (900 px de large ou moins, comme dans configurateur.scss), le panneau est un tiroir en bas : pas de décalage
const mobile = matchMedia('(max-width: 900px)');
const decalageVoulu = () => (mobile.matches ? 0 : (document.querySelector('#panneau').offsetWidth + 50) / 2);

// recul : 0 pendant l'intro, 1 ensuite (la caméra recule si la place libre pour la 3D est étroite, pour que la box tienne en largeur)
const vue = { decalage: 0, recul: 0 };
function redimensionner() {
  const l = zone.clientWidth;
  const h = zone.clientHeight;
  renderer.setSize(l, h);
  camera.aspect = l / h;
  const largeurLibre = l - 2 * vue.decalage; // sur ordi, la place à gauche du panneau
  camera.zoom = 1 - vue.recul * (1 - Math.min(1, largeurLibre / h / 1.2));
  camera.setViewOffset(l, h, vue.decalage, 0, l, h);
}
new ResizeObserver(redimensionner).observe(zone);

// 2. La lumière, comme dans Blender : un ciel gris clair + un soleil chaud
const ciel = new THREE.HemisphereLight('#ffffff', '#ffffff', 1.6);
scene.add(ciel);
const soleil = new THREE.DirectionalLight('#ffe6d0', 3);
soleil.position.set(-3.2, 7.7, 5.6);
soleil.castShadow = true;
soleil.shadow.mapSize.set(2048, 2048);
soleil.shadow.normalBias = 0.02;
soleil.shadow.camera.left = -5; soleil.shadow.camera.right = 5;
soleil.shadow.camera.top = 5; soleil.shadow.camera.bottom = -5;
scene.add(soleil);

// 3. La souris : tourner autour de la box, sans passer sous le sol
const controls = new OrbitControls(camera, renderer.domElement);
controls.enableDamping = true;
controls.maxPolarAngle = Math.PI / 2.1;

// la molette seule fait défiler la page jusqu'au footer ; pour zoomer : Ctrl + molette (ou pincer sur le pavé tactile)
// (#app attrape la molette avant le canvas : sans Ctrl, elle n'arrive pas jusqu'aux contrôles de la caméra)
zone.addEventListener('wheel', (e) => {
  if (!e.ctrlKey) e.stopPropagation();
}, { capture: true });

// 4. Les 3 box : l'intérieur en mètres, et où placer la caméra
const PORTE = 0.9;
const BOXES = {
  9:  { largeur: 2.0, profondeur: 1.8, hauteur: 2.5, camera: [3.6, 4.4, 5.2] },
  15: { largeur: 2.0, profondeur: 3.0, hauteur: 2.5, camera: [4.2, 5.2, 5.6] },
  20: { largeur: 2.0, profondeur: 4.0, hauteur: 2.5, camera: [4.8, 6.0, 5.8] },
};
const ECART = 0.02;
const PETIT = 0.6;
const CASE = 0.05;

let BOX = BOXES[9];
let NX, NZ;
let hauteurs = [];
let enIntro = true;

const loader = new GLTFLoader();
const modelesBox = {};

async function choisirBox(n) {
  BOX = BOXES[n];
  if (!modelesBox[n]) {
    const gltf = await loader.loadAsync(`assets/3d/box-${n}-fermee.glb`);
    const box = gltf.scene;
    box.traverse((o) => {
      if (o.isMesh) { o.castShadow = true; o.receiveShadow = true; }
      if (o.isLight) o.visible = false;
    });
    if (!enIntro) {
      for (const nom of ['facade', 'mur-droit', 'toit']) {
        box.getObjectByName(`box-${n}-${nom}`).visible = false;
      }
    }
    box.userData.animations = gltf.animations;
    scene.add(box);
    modelesBox[n] = box;
  }
  for (const [taille, box] of Object.entries(modelesBox)) box.visible = Number(taille) === n;

  camera.position.set(...BOX.camera);
  controls.target.set(0, 0.8, PORTE - BOX.profondeur / 2);

  document.querySelector('#taille-box').textContent = n;
  for (const bouton of document.querySelectorAll('#choix-box button')) {
    bouton.setAttribute('aria-pressed', bouton.dataset.box === String(n));
  }

  ranger();
  afficher();
  if (refuses.length > 0) {
    message.textContent = `${refuses.length} objet(s) ne rentrent pas dans la box ${n} m³ (en rouge dans la liste).`;
  } else {
    message.textContent = `Box ${n} m³ : Cliquez ou glissez un objet dans la box.`;
  }
}

// 5. Le catalogue : l'identifiant = le nom du fichier .glb et de la vignette
const CATALOGUE = [
    { id: 'carton-standard', nom: 'Carton standard' },
    { id: 'carton-livres', nom: 'Carton livres' },
    { id: 'carton-grand', nom: 'Grand carton' },
    { id: 'carton-penderie', nom: 'Carton penderie' },
    { id: 'caisse-empilable', nom: 'Caisse empilable' },
    { id: 'caisse-outils', nom: 'Caisse à outils' },
    { id: 'valise', nom: 'Valise' },
    { id: 'canape', nom: 'Canapé', rienDessus: true },
    { id: 'canape-2-places', nom: 'Canapé 2 places', rienDessus: true },
    { id: 'fauteuil', nom: 'Fauteuil', rienDessus: true },
    { id: 'table-basse', nom: 'Table basse' },
    { id: 'meuble-tv', nom: 'Meuble TV' },
    { id: 'tv-55', nom: 'TV 55"', rienDessus: true },
    { id: 'bibliotheque', nom: 'Bibliothèque' },
    { id: 'etagere-cases', nom: 'Étagère à cases' },
    { id: 'table-manger', nom: 'Table à manger' },
    { id: 'table-4-personnes', nom: 'Table 4 personnes' },
    { id: 'chaise', nom: 'Chaise', rienDessus: true },
    { id: 'armoire', nom: 'Armoire' },
    { id: 'commode', nom: 'Commode' },
    { id: 'table-chevet', nom: 'Table de chevet' },
    { id: 'matelas-140', nom: 'Matelas 140' },
    { id: 'matelas-90', nom: 'Matelas 90' },
    { id: 'sommier-140', nom: 'Sommier 140' },
    { id: 'portant-vetements', nom: 'Portant à vêtements', rienDessus: true },
    { id: 'frigo', nom: 'Frigo' },
    { id: 'frigo-top', nom: 'Frigo top' },
    { id: 'cuisiniere', nom: 'Cuisinière' },
    { id: 'lave-linge', nom: 'Lave-linge' },
    { id: 'lave-vaisselle', nom: 'Lave-vaisselle' },
    { id: 'micro-ondes', nom: 'Micro-ondes' },
    { id: 'bureau', nom: 'Bureau' },
    { id: 'chaise-bureau', nom: 'Chaise de bureau', rienDessus: true },
    { id: 'ecran-pc', nom: 'Écran PC', rienDessus: true },
    { id: 'tour-pc', nom: 'Tour PC' },
    { id: 'etagere-metal', nom: 'Étagère métal' },
    { id: 'arbre-a-chat', nom: 'Arbre à chat', rienDessus: true },
    { id: 'velo', nom: 'Vélo', rienDessus: true },
    { id: 'pneus', nom: 'Pneus' },
    { id: 'palette', nom: 'Palette' },
];

// 6. Le panneau : les boutons des box, les cards du catalogue, le bouton « vider »
const catalogue = document.querySelector('#catalogue');
const message = document.querySelector('#message');
for (const objet of CATALOGUE) {
  const bouton = document.createElement('button');
  bouton.innerHTML = `<img src="assets/3d/vignettes/${objet.id}.webp" alt=""><span>${objet.nom}</span>`;
  bouton.addEventListener('click', () => enFile(() => ajouter(objet)));

  bouton.addEventListener('pointermove', (e) => {
    const r = bouton.getBoundingClientRect();
    const x = (e.clientX - r.left) / r.width - 0.5;
    const y = (e.clientY - r.top) / r.height - 0.5;
    bouton.style.setProperty('--ry', `${x * 8}deg`);
    bouton.style.setProperty('--rx', `${-y * 8}deg`);
  });
  bouton.addEventListener('pointerleave', () => {
    bouton.style.setProperty('--rx', '0deg');
    bouton.style.setProperty('--ry', '0deg');
  });

  bouton.draggable = true;
  bouton.addEventListener('dragstart', (e) => {
    e.dataTransfer.setData('text/plain', objet.id);
    e.dataTransfer.effectAllowed = 'copy';
    zone.classList.add('depot');
  });
  bouton.addEventListener('dragend', () => zone.classList.remove('depot', 'survol'));

  catalogue.appendChild(bouton);
}

zone.addEventListener('dragover', (e) => {
  e.preventDefault();
  e.dataTransfer.dropEffect = 'copy';
  zone.classList.add('survol');
});
zone.addEventListener('dragleave', (e) => {
  if (!zone.contains(e.relatedTarget)) zone.classList.remove('survol');
});
zone.addEventListener('drop', (e) => {
  e.preventDefault();
  zone.classList.remove('depot', 'survol');
  const id = e.dataTransfer.getData('text/plain');
  const objet = CATALOGUE.find((o) => o.id === id);
  if (objet) enFile(() => ajouter(objet));
});
for (const bouton of document.querySelectorAll('#choix-box button')) {
  bouton.addEventListener('click', () => choisirBox(Number(bouton.dataset.box)));
}
document.querySelector('#vider').addEventListener('click', vider);

// 7. Ajouter et retirer des objets
const modeles = {};
const contenu = [];
let refuses = [];
const calme = matchMedia('(prefers-reduced-motion: reduce)').matches;

async function ajouter(objet, depuisPanier = false) {
  if (!modeles[objet.id]) {
    const gltf = await loader.loadAsync(`assets/3d/objets/${objet.id}.glb`);
    gltf.scene.traverse((o) => { if (o.isMesh) { o.castShadow = true; o.receiveShadow = true; } });
    modeles[objet.id] = gltf.scene;
  }
  const copie = modeles[objet.id].clone();
  const englobante = new THREE.Box3().setFromObject(copie);
  const item = {
    objet,
    copie,
    taille: englobante.getSize(new THREE.Vector3()),
    centre: englobante.getCenter(new THREE.Vector3()),
  };
  contenu.push(item);
  scene.add(copie);

  if (depuisPanier) return;

  const avant = refuses.length;
  ranger();
  const rentre = refuses.length === avant;
  if (!rentre) {
    contenu.pop();
    scene.remove(copie);
    ranger();
    message.textContent = `Plus de place pour : ${objet.nom}. Essayez une box plus grande.`;
  } else {
    message.textContent = `${objet.nom} : rangé dans la box.`;
  }
  afficher();
  if (rentre) {
    if (!calme) gsap.from(copie.position, { y: copie.position.y + 1.5, duration: 0.7, ease: 'bounce.out' });
    await envoyer('add', objet);
  }
}

function retirer(objet) {
  let index = contenu.findLastIndex((item) => item.objet === objet && !item.copie.visible);
  if (index === -1) index = contenu.findLastIndex((item) => item.objet === objet);
  scene.remove(contenu[index].copie);
  contenu.splice(index, 1);
  enFile(() => envoyer('remove', objet));
  ranger();
  afficher();
  message.textContent = `${objet.nom} : retiré de la box.`;
}

function vider() {
  for (const item of contenu) {
    scene.remove(item.copie);
    enFile(() => envoyer('remove', item.objet));
  }
  contenu.length = 0;
  ranger();
  afficher();
  message.textContent = 'La box est vide.';
}

// 8. Ranger : on replace tous les objets, du plus gros au plus petit
function ranger() {
  NX = Math.round(BOX.largeur / CASE);
  NZ = Math.round(BOX.profondeur / CASE);
  hauteurs = Array.from({ length: NX }, () => new Array(NZ).fill(0));
  refuses = [];

  const volume = (item) => item.taille.x * item.taille.y * item.taille.z;
  const ordre = [...contenu].sort((a, b) => volume(b) - volume(a));
  for (const item of ordre) {
    const place = chercherPlace(item.taille);
    item.copie.visible = place !== null;
    if (place) poser(item, place);
    else refuses.push(item);
  }
}

function chercherPlace(taille) {
  let meilleure = null;
  for (const tourne of [false, true]) {
    const l = tourne ? taille.z : taille.x;
    const p = tourne ? taille.x : taille.z;
    const nl = Math.ceil((l + ECART) / CASE);
    const np = Math.ceil((p + ECART) / CASE);

    for (let k = 0; k + np <= NZ; k++) {
      for (let i = 0; i + nl <= NX; i++) {
        let y = 0;
        let bas = BOX.hauteur;
        for (let a = i; a < i + nl; a++) {
          for (let b = k; b < k + np; b++) {
            y = Math.max(y, hauteurs[a][b]);
            bas = Math.min(bas, hauteurs[a][b]);
          }
        }
        if (y - bas > 0.05) continue;
        if (y + taille.y > BOX.hauteur) continue;
        if (y > 0 && taille.y > PETIT) continue;
        if (!meilleure || y < meilleure.y || (y === meilleure.y && k < meilleure.k)) {
          meilleure = { i, k, y, l, p, nl, np, tourne };
        }
      }
    }
  }
  return meilleure;
}

function poser(item, place) {
  gsap.killTweensOf(item.copie.position);
  const c = item.centre;
  item.copie.rotation.y = place.tourne ? Math.PI / 2 : 0;
  const cx = place.tourne ? c.z : c.x;
  const cz = place.tourne ? -c.x : c.z;
  const x = -BOX.largeur / 2 + place.i * CASE;
  const z = PORTE - BOX.profondeur + place.k * CASE;
  item.copie.position.set(x + place.l / 2 - cx, place.y, z + place.p / 2 - cz);

  const dessus = item.objet.rienDessus ? BOX.hauteur : place.y + item.taille.y;
  for (let a = place.i; a < place.i + place.nl; a++) {
    for (let b = place.k; b < place.k + place.np; b++) hauteurs[a][b] = dessus;
  }
}

// 9. Afficher la jauge (qui défile) et la liste des objets dans le panneau
const jauge = { valeur: 0 };
function dessinerJauge() {
  const remplie = document.querySelector('#jauge-remplie');
  remplie.style.width = `${jauge.valeur}%`;
  document.querySelector('#jauge-texte').textContent = `Espace utilisé : ${Math.round(jauge.valeur)} %`;
}

function afficher() {
  let total = 0;
  for (const colonne of hauteurs) for (const h of colonne) total += h;
  const pourcent = Math.round((total / (NX * NZ * BOX.hauteur)) * 100);
  gsap.to(jauge, { valeur: pourcent, duration: calme ? 0 : 0.6, ease: 'power2.out', onUpdate: dessinerJauge });

  const liste = document.querySelector('#contenu');
  liste.innerHTML = '';
  const comptes = new Map();
  for (const item of contenu) comptes.set(item.objet, (comptes.get(item.objet) || 0) + 1);
  for (const [objet, nombre] of comptes) {
    const ligne = document.createElement('li');
    const dehors = contenu.some((item) => item.objet === objet && !item.copie.visible);
    if (dehors) ligne.classList.add('dehors');
    ligne.innerHTML = `<span>${objet.nom} × ${nombre}</span>`;
    const bouton = document.createElement('button');
    bouton.textContent = '−';
    bouton.setAttribute('aria-label', `Retirer : ${objet.nom}`);
    bouton.addEventListener('click', () => retirer(objet));
    ligne.appendChild(bouton);
    liste.appendChild(ligne);
  }
}

// 10. L'intro : la box fermée dans la pénombre, puis le bouton l'ouvre
const page = document.querySelector('.page');
const boutonOuvrir = document.querySelector('#ouvrir');
let spot;
let melangeur = null;

function preparerIntro() {
  ciel.intensity = 0.25;
  soleil.intensity = 0.15;
  spot = modelesBox[9].getObjectByName('box-9-spot');
  spot.visible = true;
  spot.intensity = 30;
  camera.position.set(0.8, 1.3, 7.5);
  controls.target.set(0, 1.05, 1);
  controls.enabled = false;
}

function ouvrir(direct = false) {
  const box = modelesBox[9];
  boutonOuvrir.disabled = true;
  gsap.to(boutonOuvrir, { autoAlpha: 0, duration: 0.3 });

  melangeur = new THREE.AnimationMixer(box);
  const action = melangeur.clipAction(box.userData.animations[0]);
  action.setLoop(THREE.LoopOnce);
  action.clampWhenFinished = true;
  action.play();

  const groupes = ['facade', 'mur-droit', 'toit'].map((nom) => box.getObjectByName(`box-9-${nom}`));
  const matieres = [];
  for (const groupe of groupes) {
    groupe.traverse((o) => {
      if (o.isMesh) {
        o.material = o.material.clone();
        o.material.transparent = true;
        o.castShadow = false;
        matieres.push(o.material);
      }
    });
  }

  const fin = BOXES[9];
  const tl = gsap.timeline({
    onComplete: () => {
      for (const groupe of groupes) groupe.visible = false;
      spot.visible = false;
      controls.enabled = true;
      enIntro = false; 
    },
  });
  tl.to(camera.position, { x: 0.4, y: 1.4, z: 5.5, duration: 1.5, ease: 'power1.inOut' }, 0)
    .to(matieres, { opacity: 0, duration: 0.8, ease: 'power1.inOut' }, 1.5)
    .call(() => page.classList.remove('nuit'), null, 1.5)
    .to(ciel, { intensity: 1.6, duration: 0.8 }, 1.5)
    .to(soleil, { intensity: 3, duration: 0.8 }, 1.5)
    .to(spot, { intensity: 0, duration: 0.8 }, 1.5)
    .call(() => page.classList.remove('intro'), null, 2.3)
    .to(camera.position, { x: fin.camera[0], y: fin.camera[1], z: fin.camera[2], duration: 1, ease: 'power2.inOut' }, 2.3)
    .to(controls.target, { x: 0, y: 0.8, z: PORTE - fin.profondeur / 2, duration: 1, ease: 'power2.inOut' }, 2.3)
    .to(vue, { decalage: decalageVoulu(), recul: 1, duration: 1, ease: 'power2.inOut', onUpdate: redimensionner }, 2.3);

  if (calme || direct) tl.progress(1);
}

// 11. Le lien avec le site du dev (PHP) : c'est lui qui garde le panier, en session, et l'écrit dans la page (list.php).
const idBase = (objet) => 101 + CATALOGUE.indexOf(objet);

let file = Promise.resolve();
function enFile(action) {
  file = file.then(action).catch(() => { message.textContent = "Le panier n'a pas pu être enregistré."; });
  return file;
}

function envoyer(action, objet) {
  return fetch(`index.php?page=${action}&id=${idBase(objet)}`, { redirect: 'manual' });
}

async function chargerPanier() {
  const ids = new Map();
  for (const ligne of document.querySelectorAll('.library__item')) {
    const nom = ligne.querySelector('.library__name').textContent;
    const id = ligne.querySelector('a').getAttribute('href').match(/id=(\d+)/)[1];
    ids.set(nom, Number(id));
  }
  for (const ligne of document.querySelectorAll('.cart__item')) {
    const [, nom, nombre] = ligne.textContent.trim().match(/^(.*) x(\d+)$/);
    const objet = CATALOGUE[ids.get(nom) - 101];
    if (!objet) continue;
    for (let i = 0; i < Number(nombre); i++) await ajouter(objet, true);
  }
}

const lienBox = document.querySelector('#voir-box');
lienBox.addEventListener('click', async (e) => {
  e.preventDefault();
  await file;
  location.href = lienBox.href;
});

// 12. Sur téléphone : le panneau est un tiroir en bas de l'écran. On touche sa poignée (ou on la fait glisser)
//     pour le remonter et voir la liste et le catalogue ; la 3D garde la place au-dessus (voir configurateur.scss)
const poignee = document.querySelector('#poignee');
function tiroir(ouvert) {
  page.classList.toggle('tiroir-ouvert', ouvert);
  poignee.setAttribute('aria-expanded', ouvert);
  poignee.setAttribute('aria-label', ouvert ? 'Réduire le panneau' : 'Agrandir le panneau');
}
let departY = null;
let aGlisse = false;
poignee.addEventListener('pointerdown', (e) => {
  departY = e.clientY;
  aGlisse = false;
  try { poignee.setPointerCapture(e.pointerId); } catch { /* le navigateur refuse : on suit le doigt sans « capture » */ }
});
poignee.addEventListener('pointermove', (e) => {
  if (departY === null || Math.abs(e.clientY - departY) < 30) return;
  tiroir(e.clientY < departY); // vers le haut : on ouvre ; vers le bas : on ferme
  aGlisse = true;
  departY = null;
});
poignee.addEventListener('pointerup', () => { departY = null; });
poignee.addEventListener('click', () => {
  if (aGlisse) { aGlisse = false; return; } // le glissement a déjà fait son effet
  tiroir(!page.classList.contains('tiroir-ouvert'));
});

// si l'écran passe d'ordi à téléphone (ou l'inverse), on recalcule le décalage de la 3D
mobile.addEventListener('change', () => {
  if (page.classList.contains('intro')) return;
  vue.decalage = decalageVoulu();
  redimensionner();
});

// 13. Au démarrage : la boucle d'affichage, puis la box 9 fermée (ouverte tout de suite si le panier n'est pas vide)
let avant = 0;
renderer.setAnimationLoop((temps) => {
  const ecoule = Math.min((temps - avant) / 1000, 0.1);
  avant = temps;
  if (melangeur) melangeur.update(ecoule);
  controls.update();
  renderer.render(scene, camera);
});

await chargerPanier();
await choisirBox(9);
preparerIntro();
boutonOuvrir.addEventListener('click', () => ouvrir());

// L'intro se joue quand on arrive sur le configurateur et quand on actualise la page.
// On la saute seulement si on revient d'une autre page du configurateur (récap, devis) avec des objets dans la box :
// la personne est en train de configurer, on ne lui refait pas l'intro.
const navigation = performance.getEntriesByType('navigation')[0];
const actualise = navigation?.type === 'reload';
const depuisLeConfigurateur = document.referrer.startsWith(location.origin) || navigation?.type === 'back_forward';
if (!actualise && depuisLeConfigurateur && document.querySelector('.cart__item')) ouvrir(true);