# La Manubox · le configurateur

Configurateur PHP autonome du Projet Studio **La Manubox** (LaManu, décembre 2026), par l'équipe « Pokemon Eau ».

On place ses objets dans une box en 3D. Le site calcule le volume, recommande la box (9, 15 ou 20 m³) avec son prix par mois, puis enregistre une demande de devis. Le site vitrine, sous WordPress, est un autre projet : il renvoie vers ce configurateur.

## Sommaire

1. [Prérequis](#prérequis)
2. [Installation](#installation)
3. [Configuration](#configuration)
4. [Le parcours et les pages](#le-parcours-et-les-pages)
5. [L'organisation du code](#lorganisation-du-code)
6. [La base de données](#la-base-de-données)
7. [Le calcul du volume et de la box](#le-calcul-du-volume-et-de-la-box)
8. [La sécurité](#la-sécurité)
9. [La 3D](#la-3d)
10. [Le style (SCSS)](#le-style-scss)
11. [Montrer le site sur un autre appareil (ngrok)](#montrer-le-site-sur-un-autre-appareil-ngrok)

## Prérequis

- **PHP 8.0 ou plus**, avec l'extension `pdo_sqlite` (déjà activée dans Laragon).
- **Composer**, pour générer l'autoload des classes. Il n'y a aucune bibliothèque à télécharger.
- **Un serveur web dont la racine est le dossier du projet**. On conseille Laragon. Les chemins du code partent de `$_SERVER['DOCUMENT_ROOT']` : le site ne marche pas dans un sous-dossier comme `http://localhost/appConfigurator/`.
- **Une connexion Internet**. Three.js, GSAP et les polices (Adobe Fonts, Google Fonts) sont chargés depuis Internet : sans connexion, la 3D ne s'affiche pas.
- **Node.js**, seulement pour modifier le style (voir [Le style](#le-style-scss)). Les CSS compilés sont déjà dans le dépôt.

## Installation

### Avec Laragon (conseillé)

1. Cloner le dépôt dans `C:\laragon\www\` :

   ```bash
   cd C:\laragon\www
   git clone https://github.com/LA-MANUBOX/appConfigurator.git
   cd appConfigurator
   ```

2. Générer l'autoload des classes. Cette commande crée le dossier `vendor/`, qui n'est pas dans le dépôt :

   ```bash
   composer dump-autoload
   ```

   Sans cette étape, `index.php` s'arrête dès sa 6e ligne (`require_once vendor/autoload.php`).

3. Redémarrer Laragon (« Stop », puis « Start All » ; en français : « Arrêter », puis « Tout démarrer ») : il crée l'adresse du dossier.

4. Ouvrir **http://appconfigurator.test**.

### Sans Laragon

Dans le dossier du projet, après `composer dump-autoload` :

```bash
php -S localhost:8000
```

puis ouvrir **http://localhost:8000**.

### La base de données

Elle est fournie et remplie : `assets/sql/database.sqlite` contient les 40 objets, les 3 box et aucun devis. Il n'y a rien à importer.

`assets/sql/manubox.sql` donne la structure des tables, écrite en syntaxe MySQL, à titre de référence.

## Configuration

Tout se règle dans `config/config.php` :

| Constante | Rôle | Valeur |
|---|---|---|
| `DOCUMENT_ROOT` | La racine du site, d'où partent les chemins de la base et des vues. | `$_SERVER['DOCUMENT_ROOT']` |
| `FILL_COEFFICIENT` | Le coefficient de remplissage : il ajoute la place perdue entre les objets. | `1.2` (20 % de marge) |
| `WORDPRESS_URL` | L'adresse du site WordPress, pour le bouton « Retourner au site » de la confirmation. Vide : le bouton est caché. | à remplir |
| `MENU_CONTACT_URL` | Le lien « Contact » du menu burger. Vide : il descend au footer de la page. | à remplir |
| `MENU_CONFIDENTIALITE_URL` | Le lien « Politique de confidentialité » du menu. Vide : le lien s'affiche mais ne mène nulle part. | à remplir |
| `MENU_RESEAUX` | Les adresses Facebook, X et YouTube du menu. Un réseau sans adresse est caché. | à remplir |

Le lien « Accueil » du menu utilise aussi `WORDPRESS_URL`.

## Le parcours et les pages

`index.php` est le routeur : il lit le paramètre `?page=` et appelle le bon contrôleur.

| Adresse | Contrôleur | Ce que fait la page |
|---|---|---|
| `?page=home` (ou rien) | `ObjectsController::list()` | **Le configurateur 3D** : la box, le catalogue et la jauge. |
| `?page=add&id=…` | `ObjectsController::add()` | Ajoute un exemplaire de l'objet au chargement (en session), puis revient à l'accueil. |
| `?page=remove&id=…` | `ObjectsController::remove()` | Retire un exemplaire de l'objet, puis revient à l'accueil. |
| `?page=box` | `BoxesController::recommend()` | **Le récapitulatif** : les objets, le volume estimé, la box recommandée et son prix. |
| `?page=quote` | `QuotesController::create()` | **La demande de devis** : le formulaire (GET), puis l'enregistrement (POST). Avec un chargement vide, elle renvoie au récapitulatif. |
| `?page=confirmation&id=…` | `QuotesController::show()` | **La confirmation** du devis enregistré. |

Le chargement de l'utilisateur est gardé en session PHP, dans `$_SESSION['loading']`, sous la forme `[id de l'objet => quantité]`.

## L'organisation du code

```
appConfigurator/
├── index.php            le routeur
├── composer.json        l'autoload PSR-4 : le namespace manubox\ correspond au dossier src/
├── config/config.php    les constantes (voir Configuration)
├── src/
│   ├── Controllers/     ObjectsController, BoxesController, QuotesController
│   ├── Models/          une classe par table, avec des requêtes préparées
│   ├── Database/        Database : la connexion PDO à SQLite, créée une seule fois
│   └── Utils/           les classes métier et ViewUtils
├── templates/
│   ├── default.php      le gabarit commun : head, header, contenu de la page, footer
│   ├── header.php       le header et le menu burger
│   ├── footer.php       le footer, repris du site WordPress
│   ├── Objects/list.php      l'accueil (le configurateur 3D)
│   ├── Boxes/recommendation.php   le récapitulatif
│   └── Quotes/form.php, confirmation.php   le devis et sa confirmation
├── assets/
│   ├── 3d/              les modèles 3D (.glb) et les vignettes (.webp)
│   ├── scss/            les sources du style (la charte commune et les pages)
│   ├── css/             le CSS compilé par Sass : ne pas le modifier à la main
│   ├── js/              configurateur.js (la 3D) et menu.js (le menu burger)
│   ├── img/             les logos
│   └── sql/             database.sqlite (la base) et manubox.sql (la structure)
└── package.json         le script Sass
```

**La logique est séparée de l'affichage.** Les contrôleurs lisent la base par les modèles et préparent les données. Ensuite, `ViewUtils::renderViews()` affiche la vue de la page à l'intérieur du gabarit `default.php`.

**Les classes de `src/Utils/` :**

| Classe | Ce qu'elle représente |
|---|---|
| `StorageObject` | Un objet du catalogue, avec ses dimensions en cm. `calculateVolume()` donne son volume en m³. |
| `LoadingItem` | Une ligne du chargement : un objet et sa quantité. |
| `Loading` | Le chargement complet. `calculateTotalVolume()` additionne les volumes et applique le coefficient de remplissage. |
| `Box` | Une box : son volume et son prix par mois. `canContain()` dit si un volume y tient. |
| `BoxRecommender` | Choisit la ou les box à recommander (voir le calcul plus bas). |
| `Customer`, `Quote`, `QuoteItem` | Un client, un devis et une ligne de devis, d'après le diagramme de classes. Les contrôleurs n'en ont pas encore besoin : ils passent par les modèles. |
| `ViewUtils` | Affiche une vue dans le gabarit commun. |

## La base de données

SQLite, dans `assets/sql/database.sqlite`. Les clés étrangères sont activées à la connexion (`PRAGMA foreign_keys = ON`).

| Table | Contenu |
|---|---|
| `categories` | Les pièces : Salon, Chambre, Cuisine, Cartons, Bureau, Garage, Pro. |
| `objects` | Les 40 objets (ids 101 à 140) : pièce, nom, longueur, largeur et hauteur en cm, nom de la vignette. |
| `boxes` | Les 3 box : 9 m³ à 49 €, 15 m³ à 79 €, 20 m³ à 99 € par mois. |
| `customers` | Les clients : nom, e-mail (unique) et téléphone. |
| `quotes` | Les devis : client, date de début, durée en mois, volume total, date de création. |
| `quote_items` | Les objets d'un devis, avec leur quantité. |
| `quote_boxes` | Les box d'un devis, avec leur quantité. |

Un client qui revient avec le même e-mail n'est pas créé deux fois : son nouveau devis lui est rattaché.

## Le calcul du volume et de la box

1. Volume d'un objet = longueur × largeur × hauteur (en cm, converti en m³).
2. Volume du chargement = la somme des objets × leurs quantités, multipliée par `FILL_COEFFICIENT` (1,2). Ces 20 % représentent les vides entre les objets.
3. `BoxRecommender` compare ce volume aux 3 box :
   - il recommande **la plus petite box** qui contient tout ;
   - au-delà de 20 m³, il recommande **deux box** : la 20 m³, plus la plus petite qui contient le reste ;
   - si même deux box ne suffisent pas, le récapitulatif invite à **contacter** La Manubox.

La jauge de la page 3D est un autre calcul : elle montre la place vraiment prise par les objets rangés dans la box en 3D.

## La sécurité

- **Requêtes préparées** (PDO) pour toutes les lectures et écritures de la base.
- **Jeton CSRF** sur le formulaire de devis : il est créé avec `random_bytes(32)`, comparé avec `hash_equals()`, et supprimé après l'envoi.
- **Validation des champs** du devis : nom, e-mail, téléphone, date de début (pas dans le passé) et durée (au moins 1 mois). Les erreurs s'affichent au-dessus du formulaire, et les valeurs déjà tapées sont gardées.
- **Affichage échappé** avec `htmlspecialchars()` dans les vues, et les identifiants passés dans l'adresse sont convertis en nombres.

## La 3D

La 3D est un bloc ajouté en haut de `templates/Objects/list.php`, avec le script `assets/js/configurateur.js`. Le code PHP de la page, en dessous, reste celui du site : sa liste d'objets et son panier sont cachés à l'écran, mais la 3D les lit.

**Les bibliothèques**, chargées depuis jsDelivr par une `importmap` : Three.js 0.187 (la 3D) et GSAP 3.15 (les animations).

**Les modèles**, faits dans Blender aux dimensions réelles, en low poly (environ 2,5 Mo pour les 40 objets) :

- `assets/3d/box-9-fermee.glb`, `box-15-fermee.glb`, `box-20-fermee.glb` : les 3 box, avec l'animation d'ouverture de la porte ;
- `assets/3d/objets/` : les 40 objets en `.glb` ;
- `assets/3d/vignettes/` : une image `.webp` par objet et par box, utilisée par le catalogue et par les pages du récapitulatif et du devis.

**Le script, en 13 parties** (chacune commence par un commentaire numéroté) :

1. La scène, la caméra et le rendu. La box est décalée à gauche du panneau sur ordinateur, et centrée sur téléphone.
2. La lumière : un ciel et un soleil, comme dans Blender.
3. La souris : on tourne autour de la box ; on zoome avec **Ctrl + molette**, ou en pinçant sur un écran tactile.
4. Les 3 box : leurs dimensions intérieures et la place de la caméra.
5. Le catalogue des 40 objets.
6. Le panneau : les cards (clic ou glisser-déposer), les boutons 9 / 15 / 20 m³ et « Vider la box ».
7. Ajouter et retirer un objet.
8. Le rangement automatique : le sol est découpé en cases de 5 cm, et les objets sont rangés du plus gros au plus petit, droits ou tournés d'un quart de tour.
9. La jauge et la liste des objets, avec en rouge ceux qui ne rentrent pas.
10. L'intro : la box fermée, puis la porte qui s'ouvre avec le bouton « Configurer ma box ».
11. Le lien avec le PHP : chaque ajout ou retrait appelle `?page=add` ou `?page=remove`, un par un et dans l'ordre. Au chargement de la page, le panier en session est remis dans la 3D.
12. Le tiroir sur téléphone (900 px de large ou moins) : le panneau passe en bas de l'écran, et on le remonte avec sa poignée.
13. Le démarrage. L'intro se joue à l'arrivée et quand on actualise. Elle est sautée quand on revient du récapitulatif avec des objets dans la box.

**Ajouter un objet au catalogue :**

1. Exporter le modèle en `.glb` dans `assets/3d/objets/<identifiant>.glb`, et sa vignette en `assets/3d/vignettes/<identifiant>.webp`.
2. Ajouter la ligne dans la table `objects`, avec l'id suivant (141, puis 142…).
3. Ajouter l'objet dans `CATALOGUE` (partie 5 du script), **à la fin de la liste**. Le script retrouve l'id de la base par la position dans la liste : 101 + la position.

Accessibilité : si le système demande moins d'animations (`prefers-reduced-motion`), la chute des objets, le défilement de la jauge et l'intro sont coupés. Les boutons sans texte ont un nom lu par les lecteurs d'écran.

## Le style (SCSS)

Les sources sont dans `assets/scss/` :

| Fichier | Rôle |
|---|---|
| `_variables.scss` | **La charte commune** : couleurs, polices, arrondis. |
| `_mixins.scss` | Les effets réutilisés : le verre, la lueur, les boutons et les cartes. |
| `_header.scss`, `_menu.scss`, `_footer.scss`, `_pages.scss` | Le header, le menu burger, le footer, et les pages du récapitulatif, du devis et de la confirmation. |
| `site.scss` | Rassemble les fichiers ci-dessus → `assets/css/site.css`, chargé sur toutes les pages. |
| `configurateur.scss` | La page 3D → `assets/css/configurateur.css`. |

Pour modifier le style :

```bash
npm install          # une seule fois : installe Sass
npm run sass         # compile le SCSS en CSS
npm run sass:watch   # ou : recompile à chaque enregistrement
```

Après une modification, il faut augmenter le numéro `?v=…` du fichier modifié, pour que le navigateur reprenne la nouvelle version :

- `site.css` et `menu.js` dans `templates/default.php` ;
- `configurateur.css` et `configurateur.js` dans `templates/Objects/list.php`.

Le site s'adapte au téléphone : le header se resserre sous 700 px de large, et la page 3D passe en tiroir sous 900 px.

## Montrer le site sur un autre appareil (ngrok)

Pour ouvrir le site depuis un téléphone ou un autre PC, avec Laragon lancé :

```bash
ngrok http --host-header=appconfigurator.test 80
```

ngrok donne une adresse publique qui mène au site. L'option `--host-header` est nécessaire, parce que Laragon reconnaît le site par son nom `appconfigurator.test`. ngrok demande un compte gratuit et sa clé (`ngrok config add-authtoken …`).
