<p align="center">
  <img src="component/media/img/aaj-illustration.png" alt="AAJ - Amazon Affiliate for Joomla" width="320">
</p>

<p align="center">
  <img src="https://img.shields.io/badge/version-1.0.7-blue" alt="Version 1.0.7">
  <img src="https://img.shields.io/badge/Joomla-6-1A3867?logo=joomla&logoColor=white" alt="Joomla 6">
  <img src="https://img.shields.io/badge/PHP-8.3%2B-777BB4?logo=php&logoColor=white" alt="PHP 8.3+">
  <img src="https://img.shields.io/badge/Amazon-Creators%20API-FF9900?logo=amazon&logoColor=white" alt="Amazon Creators API">
  <img src="https://img.shields.io/badge/licence-GPL%20v2-green" alt="Licence GPL v2">
</p>

# AAJ - Amazon Affiliate Joomla

AAJ affiche des produits Amazon dans les articles Joomla à partir de votre identifiant Partenaires Amazon : fiches produit, liens texte, listes de meilleures ventes et de nouveautés. Les données (titre, prix, image, note, Prime) viennent de l'**Amazon Creators API**, le successeur de la PA-API 5, et sont mises en cache dans la base Joomla.

Le projet est un portage pour Joomla 6 du plugin WordPress AAWP, aligné sur sa version 5.1.3.

## Sommaire

- [Fonctionnalités](#fonctionnalités)
- [Prérequis](#prérequis)
- [Installation](#installation)
- [Démarrage rapide](#démarrage-rapide)
- [Mises à jour](#mises-à-jour)
- [Configuration](#configuration)
- [Utilisation : les shortcodes](#utilisation--les-shortcodes)
- [Module](#module)
- [Keyword Auto Linker](#keyword-auto-linker)
- [Cache](#cache)
- [Structure du dépôt](#structure-du-dépôt)
- [Construire les paquets](#construire-les-paquets)
- [Publier une version](#publier-une-version)
- [Tests](#tests)
- [Dépannage](#dépannage)
- [Limites connues](#limites-connues)
- [Licence](#licence)

## Fonctionnalités

- Fiches produit `box` en quatre gabarits : horizontal, vertical, liste et compact (`widget-small`). Plusieurs ASIN possibles dans un même shortcode.
- Liens texte affiliés (`link`) et champs isolés (`field`) : prix, titre, URL, note, nombre d'avis, Prime, image.
- Listes de meilleures ventes (`bestseller`) et de nouveautés (`new_releases`), par catégorie Amazon (browse node) ou par mots-clés, jusqu'à 10 produits.
- Module de site pour afficher des produits hors des articles, par exemple en colonne latérale.
- Bouton « Produit Amazon » dans l'éditeur d'articles : recherche de produits par mot-clé via l'API et insertion du shortcode.
- Back-office : tableau de bord, produits en cache, listes en cache, mots-clés, réglages avec bouton de test de connexion.
- 17 boutiques Amazon au choix (US, CA, UK, DE, FR, IT, ES, JP, AU, IN, BR, MX, NL, PL, SE, AE, SG).
- Identifiants Creators API v3 (Login with Amazon) et v2 (Cognito), version détectée automatiquement.
- Keyword Auto Linker : des mots-clés de vos articles deviennent automatiquement des liens affiliés (voir [Keyword Auto Linker](#keyword-auto-linker)).
- Liens sortants en `rel="nofollow noopener sponsored"` et texte de mention légale affilié configurable.
- Mises à jour signalées et installées depuis Joomla.
- Entièrement bilingue, français et anglais : administration, fiches produit, module et bouton d'éditeur. La langue suit celle de Joomla.

## Prérequis

| Élément | Version |
|---|---|
| Joomla | 6.x |
| PHP | 8.3 ou plus (minimum requis par Joomla 6) |
| Base de données | MySQL / MariaDB en `utf8mb4` |
| Compte Amazon | Partenaires Amazon (Associates) avec accès à la Creators API |

Il vous faut trois informations côté Amazon : le **Client ID** et le **Client Secret** de la Creators API (générés dans Associates Central), et votre **tag partenaire** (par exemple `monsite-21`).

## Installation

Installez `pkg_aaj_<version>.zip` via *Système → Installer → Extensions*. Le zip est dans les *Releases* GitHub et dans [`dist/`](dist/). Il installe quatre extensions :

| Extension | Type | Rôle |
|---|---|---|
| `com_aaj` | Composant | Back-office, client API, tables, CSS/JS. Les autres extensions chargent ses classes. |
| `plg_content_aaj` | Plugin de contenu | Transforme les shortcodes `{aaj ...}` en HTML. |
| `plg_editors-xtd_aaj` | Plugin bouton d'éditeur | Ajoute le bouton « Produit Amazon » à l'éditeur. |
| `mod_aaj_products` | Module de site | Facultatif : affiche des produits choisis, des meilleures ventes ou des nouveautés, par exemple en colonne latérale. |

Après l'installation, allez dans *Système → Plugins* et activez **AAJ - Plugin de contenu** et **AAJ - Bouton éditeur** (cherchez « aaj »). Joomla les installe désactivés.

L'installation du composant crée trois tables : `#__aaj_products` (cache des produits), `#__aaj_lists` (cache des listes) et `#__aaj_keywords` (mots-clés de l'Auto Linker). Elles sont supprimées à la désinstallation.

Pour avoir AAJ en français, il faut le pack de langue français de Joomla (*Système → Installer → Langues*).

N'installez pas les versions 1.0.2 et 1.0.3 : leur composant échoue à l'installation.

## Démarrage rapide

1. Installez le paquet et activez les deux plugins, comme ci-dessus.
2. Dans *Composants → AAJ → Réglages*, onglet *Identifiants API*, choisissez votre boutique, saisissez le Client ID, le Client Secret et le tag partenaire, puis cliquez sur **Tester la connexion**. Si le test réussit, les identifiants sont enregistrés.
3. Dans *Composants → AAJ → Produits*, saisissez un ASIN et cliquez sur **Récupérer le produit**. Le produit doit apparaître dans la liste.
4. Dans un article, cliquez sur le bouton **Produit Amazon** de l'éditeur, ou écrivez `{aaj type="box" asin="VOTRE_ASIN"}`.
5. Affichez l'article sur le site.

L'ASIN est le code de 10 caractères qui suit `/dp/` dans l'adresse d'une page produit Amazon.

## Mises à jour

Joomla signale les nouvelles versions dans *Système → Mises à jour → Extensions* et les installe depuis cet écran. Il consulte pour cela [`updates/pkg_aaj.xml`](updates/pkg_aaj.xml), sur la branche `main` de ce dépôt GitHub ; le zip vient des *Releases*.

Depuis une version antérieure à la 1.0.4, installez `pkg_aaj` une fois à la main, par-dessus l'existant.

## Configuration

Ouvrez *Composants → AAJ → Réglages* (*Settings* si Joomla est en anglais). Cette page donne les libellés français.

| Réglage | Description | Défaut |
|---|---|---|
| Client ID / Client Secret | Identifiants Creators API. Un Client ID qui commence par `amzn` (format `amzn1.application-oa2-client...`) est traité comme un identifiant v3, sinon v2. | — |
| Tag partenaire | Votre tag partenaire, ajouté à tous les liens. | — |
| Boutique Amazon | Marketplace Amazon utilisée pour les requêtes et les liens. | `com` |
| Durée du cache | En heures. Au-delà, le produit est redemandé à l'API au prochain affichage. | `720` (30 jours) |
| Nom du shortcode | Nom de shortcode supplémentaire (`amz` permet `{amz ...}`). `{aaj ...}` fonctionne toujours. | `aaj` |
| Longueur du titre | Nombre de caractères avant coupure du titre. | `100` |
| Style du bouton | `amazon` (dégradé orange) ou `standard`. | `amazon` |
| Gabarit par défaut | Gabarit des fiches : `horizontal`, `vertical` ou `list`. | `horizontal` |
| Mention légale | Texte affiché sous chaque bloc de produits (par exemple « En tant que Partenaire Amazon, je réalise un bénéfice sur les achats remplissant les conditions requises »). | vide |

Le bouton **Tester la connexion** fait une vraie recherche d'un produit sur la Creators API avant d'enregistrer les identifiants.

## Utilisation : les shortcodes

Les shortcodes s'écrivent directement dans le texte d'un article, ou s'insèrent avec le bouton AAJ de l'éditeur. Les guillemets simples ou doubles sont acceptés, et une valeur entre guillemets doubles peut contenir une apostrophe (`title="Voir l'offre"`). Si vous avez défini un *Nom du shortcode*, il s'emploie à la place de `aaj`. Enfin, les accolades encodées par certains éditeurs (JCE par exemple) sont gérées.

### Fiche produit

```text
{aaj type="box" asin="B08N5WRWNW"}
{aaj type="box" asin="B08N5WRWNW,B07FZ8S74R" template="vertical"}
```

`id` est accepté comme alias de `asin`. Si un ASIN n'est pas trouvé par l'API, une fiche de repli s'affiche avec un simple lien vers la page Amazon.

### Lien texte

```text
{aaj type="link" asin="B08N5WRWNW"}
{aaj type="link" asin="B08N5WRWNW" title="Voir ce casque sur Amazon"}
```

Sans `title`, le texte du lien est le titre du produit.

### Meilleures ventes et nouveautés

```text
{aaj type="bestseller" category="13921051" items="5"}
{aaj type="bestseller" keywords="casque bluetooth" items="10" template="list"}
{aaj type="new_releases" category="13921051"}
```

`category` accepte un identifiant de catégorie Amazon (browse node, numérique) ou des mots-clés. `keywords` est un alias. `items` vaut 10 par défaut et ne peut pas dépasser 10.

### Champ isolé

Pour glisser une information dans une phrase :

```text
Il coûte actuellement {aaj type="field" asin="B08N5WRWNW" field="price"}.
```

| `field` | Résultat |
|---|---|
| `price` | Devise et prix |
| `title` | Titre du produit |
| `url` | URL affiliée |
| `rating` | Note moyenne |
| `reviews` | Nombre d'avis |
| `prime` | « Oui » ou « Non », dans la langue du site |
| `image` | Balise `<img>` ; ajoutez `size="small"`, `"medium"` (défaut) ou `"large"` |

### Récapitulatif des attributs

| Attribut | Types concernés | Valeurs |
|---|---|---|
| `type` | tous | `box` (défaut), `link`, `bestseller`, `new_releases`, `field` |
| `asin` / `id` | `box`, `link`, `field` | Un ASIN, ou plusieurs séparés par des virgules pour `box` (`field` n'accepte que `asin`) |
| `template` | `box`, `bestseller`, `new_releases` | `horizontal`, `vertical`, `list`, `widget-small` |
| `title` | `link` | Texte du lien |
| `category` / `keywords` | `bestseller`, `new_releases` | Browse node ou mots-clés |
| `items` | `bestseller`, `new_releases` | 1 à 10 |
| `field`, `size` | `field` | Voir le tableau ci-dessus |

## Module

Dans *Contenu → Modules du site*, créez un module **AAJ - Produits Amazon**, puis réglez-le :

| Réglage | Description | Défaut |
|---|---|---|
| Contenu | Produits choisis, meilleures ventes ou nouveautés | Produits choisis |
| ASIN | Pour les produits choisis : un ou plusieurs ASIN séparés par des virgules | vide |
| Catégorie ou mots-clés | Pour les listes : identifiant de catégorie Amazon ou mots-clés | vide |
| Nombre de produits | Pour les listes : 1 à 10 | `5` |
| Gabarit | Compact, liste, vertical ou horizontal | Compact |

Choisissez ensuite une position du template et les pages où l'afficher, comme pour tout module Joomla. Le plugin de contenu AAJ doit être activé, sinon le module n'affiche rien.

## Keyword Auto Linker

Dans *Composants → AAJ → Mots-clés*, associez un mot-clé à un ASIN (lien vers la page produit) ou à des termes de recherche Amazon. Le plugin de contenu remplace ensuite ce mot-clé par un lien affilié dans les articles, mot entier et sans tenir compte de la casse. Le mot-clé le plus long l'emporte (« casque bluetooth » avant « casque »).

Ne sont jamais modifiés : les liens existants, les blocs `code`, `pre`, `script` et `style`, les attributs HTML et les shortcodes `{aaj}`. Les titres `h1` à `h6` sont ignorés sauf réglage contraire.

Réglages (*Réglages → Auto Linker*) :

| Réglage | Description | Défaut |
|---|---|---|
| Activer l'Auto Linker | Active la fonction. Sans mot-clé actif, rien ne change. | activé |
| Limite par mot-clé | Liens par mot-clé dans un article, remplaçable mot-clé par mot-clé (`0` = illimité) | `2` |
| Liens max. par article | Tous mots-clés confondus (`0` = illimité) | `6` |
| Liens dans les titres | Remplace aussi dans les titres | non |
| Liens dans les listes de blog et articles en vedette | Vues blog de catégorie et articles en vedette, en plus des articles seuls | non |
| Liens dans les modules personnalisés | Modules « Contenu personnalisé » avec « Préparer le contenu » | oui |
| Ouverture, attribut `rel` et classe CSS des liens | Attributs des liens (`rel` doit garder `sponsored`) | `_blank`, `sponsored nofollow`, vide |

## Cache

Chaque produit récupéré est enregistré dans `#__aaj_products`, chaque liste dans `#__aaj_lists`. Le rafraîchissement est paresseux : quand une page affiche un produit dont le cache a dépassé la durée configurée, AAJ interroge l'API à ce moment-là. Il n'y a pas de tâche planifiée.

Si Amazon ne répond pas, AAJ continue d'afficher l'ancienne version du produit ou de la liste. Il attend ensuite 5 minutes avant de réessayer : pour tous les appels si le service ou les identifiants sont en cause, sinon pour ce produit ou cette liste seulement. Changer les identifiants dans les réglages met fin à l'attente.

Pour forcer une mise à jour, supprimez le produit ou la liste dans *Composants → AAJ → Produits* ou *Listes* ; ils seront rechargés au prochain affichage. Pour ajouter un produit ou actualiser sa ligne tout de suite, saisissez son ASIN dans *Produits* et cliquez sur **Récupérer le produit**.

## Structure du dépôt

```text
component/                  com_aaj
├── aaj.xml                 manifeste
├── admin/
│   ├── classes/
│   │   ├── Api/AmazonApi.php           client Creators API (jeton OAuth, getItems, searchItems, listes)
│   │   ├── Product/AajProduct.php      conversion réponse API -> ligne de cache, accès aux champs
│   │   ├── Helper/RenderHelper.php     helpers utilisés par les gabarits
│   │   ├── Helper/AutoLinker.php       Keyword Auto Linker (traitement du texte)
│   │   ├── Helper/Shortcode.php        reconnaissance des shortcodes
│   │   ├── Helper/ConfigHelper.php
│   │   └── Database/ProductsTable.php  table des produits
│   ├── controllers/        dashboard, products, lists, keywords, settings, api (recherche, Fetch Product)
│   ├── views/              dashboard, products, lists, keywords, settings, asinpicker
│   ├── sql/                install / uninstall / updates
│   └── language/           en-GB, fr-FR
├── media/                  css, js, images (installés dans media/com_aaj)
└── site/aaj.php
plugin/                     plg_content_aaj (shortcodes + gabarits tmpl/{box,bestseller,new_releases})
plugin_xtd/                 plg_editors-xtd_aaj (bouton d'éditeur)
module/                     mod_aaj_products (réglages ; l'affichage passe par le plugin de contenu)
tests/check_api.php         autotest sans Joomla
tests/check_updates.php     cohérence manifestes / updates / dist
tests/check_language.php    textes français et anglais complets
package/pkg_aaj.xml         manifeste du paquet qui regroupe les quatre extensions
build.php                   construit le paquet et updates/pkg_aaj.xml
updates/                    fichiers lus par Joomla pour les alertes de mise à jour (seul pkg_aaj.xml évolue ; les quatre autres servent aux sites restés en 1.0.3)
dist/                       paquets zip installables
```

Les classes du composant utilisent l'espace de noms `Aaj\Component\Aaj\Administrator\`. Le plugin de contenu enregistre son propre autoloader vers `administrator/components/com_aaj/classes`.

### Personnaliser l'affichage

Les gabarits HTML sont dans `plugin/tmpl/<type>/<gabarit>.php` (`plugins/content/aaj/tmpl/` sur un site installé). Si un gabarit manque pour une liste, celui de `box` est utilisé. Chaque gabarit reçoit un objet `$r` (`RenderHelper`) avec `$r->item` (le produit `AajProduct`), `$r->atts` (attributs du shortcode) et `$r->type`. Les styles sont dans `component/media/css/main.css`, avec des classes BEM préfixées `aaj-` (`aaj-product`, `aaj-product__title`, `aaj-product__btn`...).

Un nom de gabarit inconnu retombe sur `horizontal`.

Une mise à jour d'AAJ remplace les fichiers livrés. Pour garder vos changements, créez un gabarit sous un autre nom (par exemple `tmpl/box/perso.php`) et appelez-le avec `template="perso"`. Les textes des boutons se changent dans *Système → Surcharges de langue* (constantes `PLG_CONTENT_AAJ_...` pour les fiches, `COM_AAJ_...` pour l'administration).

## Construire les paquets

```bash
php build.php
```

La commande crée `dist/pkg_aaj_<version>.zip` et met à jour `updates/pkg_aaj.xml` (version, lien, empreinte). La version vient de `package/pkg_aaj.xml`.

## Publier une version

1. Mettre le nouveau numéro dans la balise `<version>` de `package/pkg_aaj.xml` et des quatre manifestes.
2. Lancer `php build.php`, puis supprimer l'ancien zip de `dist/`.
3. Lancer les trois scripts de `tests/`, qui doivent afficher `OK` (voir [Tests](#tests)).
4. Fusionner dans `main`, puis créer aussitôt la release GitHub `v<version>` avec le zip de `dist/`, sans le reconstruire. L'alerte part dès la fusion : tant que la release n'existe pas, le téléchargement échoue.

## Tests

Un autotest vérifie, sans installation Joomla, la conversion des réponses de l'API (champs prix, remise, disponibilité, Prime, avis), la pagination des listes, les champs et l'en-tête envoyés à l'API (comparés au SDK officiel 1.3.0), l'Auto Linker et la lecture des shortcodes :

```bash
php -d zend.assertions=1 tests/check_api.php
```

Un second vérifie que les manifestes, le fichier de mise à jour et le zip de `dist/` concordent :

```bash
php tests/check_updates.php
```

Un troisième vérifie que le français et l'anglais ont les mêmes textes, et qu'aucun ne manque :

```bash
php tests/check_language.php
```

Chacun affiche `OK` si tout passe.

La 1.0.6 a été installée et contrôlée en français et en anglais sur Joomla 6.0.0 et 6.2.2. Les shortcodes et le module ont été testés en 1.0.5 sur Joomla 6.0.0 avec une API Amazon simulée. La 1.0.7 a été installée par-dessus la 1.0.6 sur Joomla 6.2.2, et les pannes d'Amazon ont été simulées. Les appels réels à Amazon n'ont pas encore été vérifiés.

## Dépannage

| Symptôme | À vérifier |
|---|---|
| Le texte `{aaj ...}` s'affiche tel quel | Le plugin **AAJ - Plugin de contenu** est-il activé ? |
| Une fiche affiche seulement un lien « Voir le produit sur Amazon » | L'API n'a pas renvoyé le produit : relancez *Tester la connexion*, puis vérifiez l'ASIN et la boutique choisie. |
| Une liste n'affiche rien | Identifiants, puis catégorie ou mots-clés. |
| Le module n'affiche rien | Plugin de contenu activé, ASIN ou catégorie renseignés, position et pages du module. |
| Le bouton d'éditeur n'apparaît pas | Le plugin **AAJ - Bouton éditeur** est-il activé ? |
| Le bouton d'éditeur affiche une erreur 403 | L'utilisateur doit avoir l'accès à l'interface d'administration du composant AAJ. |
| Aucune alerte de mise à jour | *Système → Mises à jour → Extensions*, puis *Vider le cache* et *Rechercher des mises à jour*. |

Les erreurs de l'API sont écrites dans les journaux Joomla, catégorie `com_aaj`.

## Limites connues

- **Rafraîchissement du cache** : uniquement à l'affichage, pas de tâche planifiée (voir [Cache](#cache)).
- La Creators API applique ses propres quotas et conditions d'accès. En cas d'échec, les erreurs sont écrites dans les journaux Joomla (catégorie `com_aaj`).

## Historique des versions

Voir [CHANGELOG.md](CHANGELOG.md).

## Licence

Distribué sous licence GNU GPL v2, voir [LICENSE](LICENSE).

AAJ n'est ni affilié à Amazon ni approuvé par Amazon. Amazon et le logo Amazon sont des marques d'Amazon.com, Inc. ou de ses filiales. Le respect du contrat d'exploitation du Programme Partenaires Amazon (mentions légales, usage des prix) reste à la charge de l'éditeur du site.
