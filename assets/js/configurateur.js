import * as THREE from 'three';
import { GLTFLoader } from 'three/addons/loaders/GLTFLoader.js';
import { OrbitControls } from 'three/addons/controls/OrbitControls.js';
import { gsap } from 'gsap';

// 1. La scène, la caméra et le rendu, dans la zone de gauche (#app)
const zone = document.querySelector('#app');
const scene = new THREE.Scene();
scene.background = new THREE.Color('#bcbcbc');

const camera = new THREE.PerspectiveCamera(35, 1, 0.1, 100);

const renderer = new THREE.WebGLRenderer({ antialias: true });
renderer.setPixelRatio(Math.min(devicePixelRatio, 2));
renderer.shadowMap.enabled = true;
zone.appendChild(renderer.domElement);

// la 3D prend toute la place de la zone de gauche, même si on redimensionne
function redimensionner() {
  renderer.setSize(zone.clientWidth, zone.clientHeight);
  camera.aspect = zone.clientWidth / zone.clientHeight;
  camera.updateProjectionMatrix();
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

// 4. Les 3 box : l'intérieur en mètres, et où placer la caméra
//    la porte est toujours en z = 0.9 : les grandes box s'allongent vers le fond
const PORTE = 0.9;
const BOXES = {
  9:  { largeur: 2.0, profondeur: 1.8, hauteur: 2.5, camera: [3.6, 4.4, 5.2] },
  15: { largeur: 2.0, profondeur: 3.0, hauteur: 2.5, camera: [4.2, 5.2, 5.6] },
  20: { largeur: 2.0, profondeur: 4.0, hauteur: 2.5, camera: [4.8, 6.0, 5.8] },
};
const ECART = 0.02; // 2 cm entre deux objets
const PETIT = 0.6;  // seuls les objets de moins de 60 cm de haut s'empilent
const CASE = 0.05;  // le sol est découpé en cases de 5 cm

let BOX = BOXES[9];  // la box choisie
let NX, NZ;          // le nombre de cases en largeur et en profondeur
let hauteurs = [];   // la carte des hauteurs : jusqu'où chaque case est remplie
let enIntro = true;  // vrai tant que la box n'a pas été ouverte par le bouton

const loader = new GLTFLoader();
const modelesBox = {}; // les box déjà chargées

async function choisirBox(n) {
  BOX = BOXES[n];
  // on charge la box la première fois, et on l'ouvre (façade, mur droit et toit cachés)
  if (!modelesBox[n]) {
    const gltf = await loader.loadAsync(`assets/3d/box-${n}-fermee.glb`);
    const box = gltf.scene;
    box.traverse((o) => {
      if (o.isMesh) { o.castShadow = true; o.receiveShadow = true; }
      if (o.isLight) o.visible = false;
    });
    // pendant l'intro, la box reste fermée : c'est le bouton qui l'ouvrira
    if (!enIntro) {
      for (const nom of ['facade', 'mur-droit', 'toit']) {
        box.getObjectByName(`box-${n}-${nom}`).visible = false;
      }
    }
    box.userData.animations = gltf.animations; // l'ouverture du rideau, faite dans Blender
    scene.add(box);
    modelesBox[n] = box;
  }
  // on n'affiche que la box choisie
  for (const [taille, box] of Object.entries(modelesBox)) box.visible = Number(taille) === n;

  // la caméra regarde le milieu de la box
  camera.position.set(...BOX.camera);
  controls.target.set(0, 0.8, PORTE - BOX.profondeur / 2);

  // le titre et les boutons du panneau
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
//    rienDessus : on ne pose rien sur cet objet (canapé, chaise, vélo, écran…)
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

  // glisser-déposer : on peut attraper la card…
  bouton.draggable = true;
  bouton.addEventListener('dragstart', (e) => {
    e.dataTransfer.setData('text/plain', objet.id); // on emporte l'identifiant de l'objet
    e.dataTransfer.effectAllowed = 'copy';
    zone.classList.add('depot');                    // la 3D montre qu'elle attend un objet
  });
  bouton.addEventListener('dragend', () => zone.classList.remove('depot', 'survol'));

  catalogue.appendChild(bouton);
}

// … et la lâcher sur la 3D (#app) pour la ranger dans la box
zone.addEventListener('dragover', (e) => {
  e.preventDefault(); // sans ça, le navigateur refuse qu'on lâche quelque chose ici
  e.dataTransfer.dropEffect = 'copy';
  zone.classList.add('survol');
});
zone.addEventListener('dragleave', (e) => {
  // on ne quitte vraiment la zone que si la souris va hors de #app (pas juste sur le canvas)
  if (!zone.contains(e.relatedTarget)) zone.classList.remove('survol');
});
zone.addEventListener('drop', (e) => {
  e.preventDefault();
  zone.classList.remove('depot', 'survol');
  const id = e.dataTransfer.getData('text/plain');
  const objet = CATALOGUE.find((o) => o.id === id);
  if (objet) enFile(() => ajouter(objet)); // si on lâche autre chose qu'une card, on ne fait rien
});
for (const bouton of document.querySelectorAll('#choix-box button')) {
  bouton.addEventListener('click', () => choisirBox(Number(bouton.dataset.box)));
}
document.querySelector('#vider').addEventListener('click', vider);

// 7. Ajouter et retirer des objets
const modeles = {};  // les .glb déjà chargés, pour ne pas les recharger à chaque clic
const contenu = [];  // tout ce que le client a mis dans la box
let refuses = [];    // ce qui ne rentre pas (après un changement de box)

async function ajouter(objet, depuisPanier = false) {
  if (!modeles[objet.id]) {
    const gltf = await loader.loadAsync(`assets/3d/objets/${objet.id}.glb`);
    gltf.scene.traverse((o) => { if (o.isMesh) { o.castShadow = true; o.receiveShadow = true; } });
    modeles[objet.id] = gltf.scene;
  }
  const copie = modeles[objet.id].clone();
  // on mesure l'objet : sa taille et le centre de sa boîte englobante
  const englobante = new THREE.Box3().setFromObject(copie);
  const item = {
    objet,
    copie,
    taille: englobante.getSize(new THREE.Vector3()),
    centre: englobante.getCenter(new THREE.Vector3()),
  };
  contenu.push(item);
  scene.add(copie);

  // un objet qui vient du panier du site y est déjà enregistré : on le garde, même s'il ne rentre pas
  if (depuisPanier) return;

  // on range tout de nouveau ; si ça fait un refus de plus, l'objet ne rentre pas : on l'enlève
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
  if (rentre) await envoyer('add', objet); // il rentre : on l'enregistre aussi dans le panier du site
}

function retirer(objet) {
  // on retire en priorité un exemplaire qui ne rentre pas, sinon le dernier ajouté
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
    enFile(() => envoyer('remove', item.objet)); // un « retirer » par objet dans le panier du site
  }
  contenu.length = 0;
  ranger();
  afficher();
  message.textContent = 'La box est vide.';
}

// 8. Ranger : on vide la carte des hauteurs, puis on replace TOUS les objets,
//    du plus gros au plus petit (comme un vrai déménageur)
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

// chercher une place : on essaie toutes les cases, dans les deux sens,
// et on garde la place la plus basse, puis la plus au fond, puis la plus à gauche
function chercherPlace(taille) {
  let meilleure = null;
  for (const tourne of [false, true]) {
    const l = tourne ? taille.z : taille.x; // largeur au sol (tourné d'un quart de tour ou pas)
    const p = tourne ? taille.x : taille.z; // profondeur au sol
    const nl = Math.ceil((l + ECART) / CASE); // nombre de cases occupées
    const np = Math.ceil((p + ECART) / CASE);

    for (let k = 0; k + np <= NZ; k++) {     // du fond vers la porte
      for (let i = 0; i + nl <= NX; i++) {   // de gauche à droite
        // l'objet se pose sur ce qu'il y a de plus haut sous lui (y)
        let y = 0;
        let bas = BOX.hauteur;
        for (let a = i; a < i + nl; a++) {
          for (let b = k; b < k + np; b++) {
            y = Math.max(y, hauteurs[a][b]);
            bas = Math.min(bas, hauteurs[a][b]);
          }
        }
        if (y - bas > 0.05) continue;             // pas posé à plat : il flotterait au-dessus d'un trou
        if (y + taille.y > BOX.hauteur) continue; // ça dépasse du toit
        if (y > 0 && taille.y > PETIT) continue;  // les gros meubles restent au sol
        if (!meilleure || y < meilleure.y || (y === meilleure.y && k < meilleure.k)) {
          meilleure = { i, k, y, l, p, nl, np, tourne };
        }
      }
    }
  }
  return meilleure; // null s'il n'y a aucune place
}

// poser l'objet à la place trouvée, puis noter les cases qu'il occupe
function poser(item, place) {
  const c = item.centre;
  item.copie.rotation.y = place.tourne ? Math.PI / 2 : 0;
  const cx = place.tourne ? c.z : c.x; // le décalage du centre tourne avec l'objet
  const cz = place.tourne ? -c.x : c.z;
  const x = -BOX.largeur / 2 + place.i * CASE;           // le coin fond-gauche de la place
  const z = PORTE - BOX.profondeur + place.k * CASE;
  item.copie.position.set(x + place.l / 2 - cx, place.y, z + place.p / 2 - cz);

  const dessus = item.objet.rienDessus ? BOX.hauteur : place.y + item.taille.y;
  for (let a = place.i; a < place.i + place.nl; a++) {
    for (let b = place.k; b < place.k + place.np; b++) hauteurs[a][b] = dessus;
  }
}

// 9. Afficher la jauge et la liste des objets dans le panneau
function afficher() {
  // la jauge : l'espace utilisé, lu sur la carte des hauteurs
  // (ce qui est rempli, plus ce qui ne sert plus : le dessus d'un canapé, les petits trous…)
  let total = 0;
  for (const colonne of hauteurs) for (const h of colonne) total += h;
  const pourcent = Math.round((total / (NX * NZ * BOX.hauteur)) * 100);
  document.querySelector('#jauge-remplie').style.width = `${pourcent}%`;
  document.querySelector('#jauge-texte').textContent = `Espace utilisé : ${pourcent} %`;

  // la liste : une ligne par sorte d'objet, avec le nombre et un bouton « − »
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
const JOUR = scene.background.clone();  // le gris clair de la séance 1
let spot;                               // le spot sous la lampe de la box
let melangeur = null;                   // joue l'animation du rideau

function preparerIntro() {
  // la pénombre : un fond sombre, peu de ciel, presque pas de soleil
  scene.background.set('#262626');
  ciel.intensity = 0.25;
  soleil.intensity = 0.15;
  // le spot de la box éclaire la porte
  spot = modelesBox[9].getObjectByName('box-9-spot');
  spot.visible = true;
  spot.intensity = 30;
  // la caméra face à la porte, et on ne peut pas encore tourner
  camera.position.set(0.8, 1.3, 7.5);
  controls.target.set(0, 1.05, 1);
  controls.enabled = false;
}

function ouvrir() {
  const box = modelesBox[9];
  boutonOuvrir.disabled = true;
  gsap.to(boutonOuvrir, { autoAlpha: 0, duration: 0.3 });

  // 1. le rideau monte : on joue l'animation faite dans Blender (1,5 s), une seule fois
  melangeur = new THREE.AnimationMixer(box);
  const action = melangeur.clipAction(box.userData.animations[0]);
  action.setLoop(THREE.LoopOnce);
  action.clampWhenFinished = true; // il reste en haut à la fin
  action.play();

  // 2. ce qui va disparaître : chaque pièce reçoit sa propre matière,
  //    sinon les murs qu'on garde (mêmes matières) disparaîtraient aussi
  const groupes = ['facade', 'mur-droit', 'toit'].map((nom) => box.getObjectByName(`box-9-${nom}`));
  const matieres = [];
  for (const groupe of groupes) {
    groupe.traverse((o) => {
      if (o.isMesh) {
        o.material = o.material.clone();
        o.material.transparent = true;
        o.castShadow = false; // une pièce qui s'efface ne doit plus faire d'ombre
        matieres.push(o.material);
      }
    });
  }

  // 3. la timeline : chaque ligne dit quoi animer, et à quelle seconde ça commence
  const fin = BOXES[9];
  const tl = gsap.timeline({
    onComplete: () => {
      for (const groupe of groupes) groupe.visible = false;
      spot.visible = false;
      controls.enabled = true;
      enIntro = false; 
    },
  });
  tl.to(camera.position, { x: 0.4, y: 1.4, z: 5.5, duration: 1.5, ease: 'power1.inOut' }, 0) // on s'approche pendant que le rideau monte
    .to(matieres, { opacity: 0, duration: 0.8, ease: 'power1.inOut' }, 1.5)            // façade, mur droit et toit en fondu
    .to(scene.background, { r: JOUR.r, g: JOUR.g, b: JOUR.b, duration: 0.8 }, 1.5)    // le jour se lève
    .to(ciel, { intensity: 1.6, duration: 0.8 }, 1.5)
    .to(soleil, { intensity: 3, duration: 0.8 }, 1.5)
    .to(spot, { intensity: 0, duration: 0.8 }, 1.5)
    .call(() => page.classList.remove('intro'), null, 2.3)                            // le panneau arrive (CSS)
    .to(camera.position, { x: fin.camera[0], y: fin.camera[1], z: fin.camera[2], duration: 1, ease: 'power2.inOut' }, 2.3)
    .to(controls.target, { x: 0, y: 0.8, z: PORTE - fin.profondeur / 2, duration: 1, ease: 'power2.inOut' }, 2.3);

  // si l'ordinateur demande moins d'animations (réglage d'accessibilité), on saute à la fin
  if (matchMedia('(prefers-reduced-motion: reduce)').matches) tl.progress(1);
}

// 11. Le lien avec le site du dev (PHP) : c'est lui qui garde le panier, en session.
//     Ses adresses : index.php?page=add&id=…, ?page=remove&id=… et ?page=box
//     Dans sa base, nos 40 objets ont les ids 101 à 140, dans l'ordre du CATALOGUE.
const idBase = (objet) => 101 + CATALOGUE.indexOf(objet);

// la file d'attente : les actions passent l'une après l'autre, dans l'ordre des clics
// (sinon deux clics rapides se mélangent, et le lien « Voir ma box » partirait trop tôt)
let file = Promise.resolve();
function enFile(action) {
  file = file.then(action).catch(() => { message.textContent = "Le panier n'a pas pu être enregistré."; });
  return file;
}

function envoyer(action, objet) {
  // redirect 'manual' : on n'a pas besoin de la page qu'il renvoie après
  return fetch(`index.php?page=${action}&id=${idBase(objet)}`, { redirect: 'manual' });
}

// au chargement : on lit « Mon chargement » sur sa page d'accueil,
// pour remettre dans la box ce que le client avait déjà choisi
async function chargerPanier() {
  const reponse = await fetch('index.php?page=home');
  const doc = new DOMParser().parseFromString(await reponse.text(), 'text/html');
  // sur sa page, chaque objet a un nom et un lien « Ajouter » qui contient son id
  const ids = new Map();
  for (const ligne of doc.querySelectorAll('.library__item')) {
    const nom = ligne.querySelector('.library__name').textContent;
    const id = ligne.querySelector('a').getAttribute('href').match(/id=(\d+)/)[1];
    ids.set(nom, Number(id));
  }
  // son panier : une ligne « Canapé x2 » par objet
  for (const ligne of doc.querySelectorAll('.cart__item')) {
    const [, nom, nombre] = ligne.textContent.trim().match(/^(.*) x(\d+)$/);
    const objet = CATALOGUE[ids.get(nom) - 101];
    if (!objet) continue; // un objet de sa base qui n'a pas de modèle 3D
    for (let i = 0; i < Number(nombre); i++) await ajouter(objet, true);
  }
}

// le lien « Voir ma box » attend que la file soit vide avant de changer de page
const lienBox = document.querySelector('#voir-box');
lienBox.addEventListener('click', async (e) => {
  e.preventDefault();
  await file;
  location.href = lienBox.href;
});

// 12. Au démarrage : la boucle d'affichage, puis la box 9 fermée
let avant = 0;
renderer.setAnimationLoop((temps) => {
  const ecoule = Math.min((temps - avant) / 1000, 0.1); // secondes depuis l'image d'avant
  avant = temps;
  if (melangeur) melangeur.update(ecoule);
  controls.update();
  renderer.render(scene, camera);
});

await chargerPanier();
await choisirBox(9); // range tout ce qui vient du panier
preparerIntro();
boutonOuvrir.addEventListener('click', ouvrir);