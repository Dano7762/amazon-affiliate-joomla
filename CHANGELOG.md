# Changelog

Les versions suivent le [versionnage sémantique](https://semver.org/lang/fr/).

## [1.0.7] - 2026-12-24

### Corrigé

- Une liste (meilleures ventes, nouveautés) dont le cache avait expiré disparaissait de la page quand Amazon ne répondait pas. L'ancienne liste reste maintenant affichée.
- Après un appel en échec, AAJ attend 5 minutes avant de réessayer, au lieu de rappeler Amazon à chaque affichage de la page.

### Supprimé

- Code jamais utilisé : `CacheManager`, `ListsTable`, `ConfigHelper::buildApi()` et `ConfigHelper::saveComponent()`.

## [1.0.6] - 2026-12-24

### Ajouté

- Administration entièrement bilingue, français et anglais : écrans, menus, messages, fenêtre d'insertion de l'éditeur, noms et descriptions des extensions. La langue suit celle de Joomla.
- `tests/check_language.php` signale tout texte manquant dans une des deux langues.

### Corrigé

- Aide des réglages : elle parlait d'une clé AWS4 qu'AAJ ne gère pas. Elle décrit maintenant les identifiants Creators API et renvoie vers le compte Partenaires de la boutique choisie.
- Le plugin de contenu et le bouton d'éditeur ont un nom lisible dans la liste des extensions.

### Modifié

- README : démarrage rapide, réglages du module, dépannage.

## [1.0.5] - 2026-12-24

### Ajouté

- Le module `mod_aaj_products` affiche des produits : ASIN choisis, meilleures ventes ou nouveautés, avec quatre gabarits. Il s'appuie sur le plugin de contenu, qui doit être activé.
- Gabarit `widget-small` (compact), utilisable aussi dans les shortcodes.
- Bouton *Fetch Product* de la page *Products*.
- Le réglage *Shortcode Tag* est pris en compte. `{aaj ...}` reste toujours reconnu.
- Textes des fiches produit traduits en français et en anglais.

### Corrigé

- Un article contenant un shortcode n'est plus décodé en entier : du code affiché en exemple (`&lt;script&gt;`) devenait du HTML actif.
- Un attribut peut contenir une apostrophe : `title="Voir l'offre"` était ignoré.

## [1.0.4] - 2026-12-24

### Corrigé

- Le composant s'installe de nouveau : en 1.0.2 et 1.0.3, un chemin SQL erroné dans le manifeste faisait échouer l'installation.
- Les tables sont bien créées à l'installation. En 1.0.0 et 1.0.1, Joomla ignorait le fichier SQL sans le signaler ; la mise à niveau crée les tables manquantes.
- Pages *Dashboard*, *Products* et *Lists* : erreur 500 sur Joomla 6 (classes `JRoute`, `JHtml`, `JSession` supprimées).
- Les produits reçus de l'API sont bien enregistrés en cache. L'insertion SQL était invalide, la fiche de repli s'affichait donc toujours.
- Bouton *Supprimer* des pages *Products* et *Lists*.
- Recherche de produits du bouton d'éditeur : elle appelait la partie publique du composant, qui ne la gère pas.

### Modifié

- Un seul zip à installer, `pkg_aaj`, qui contient les quatre extensions. Il s'installe aussi par-dessus une version antérieure.
- Une seule alerte de mise à jour, pour le paquet. Les quatre extensions portent désormais le même numéro de version que lui.
- `build.php` construit le paquet et son fichier de mise à jour.

## [1.0.3] - 2026-12-24

Concerne les quatre extensions : `com_aaj` et `plg_content_aaj` passent en 1.0.3, le module et le bouton d'éditeur en 1.0.1.

### Ajouté

- Alertes de mise à jour dans Joomla (*Système → Mises à jour → Extensions*) : chaque extension consulte son fichier `updates/*.xml` sur le dépôt GitHub. Les sites en 1.0.2 ou avant doivent installer cette version à la main une dernière fois.
- `tests/check_updates.php` vérifie que manifestes, fichiers de mise à jour et zips concordent.

## [1.0.2] - 2026-12-23

Alignement sur AAWP 5.1.3. Concerne `com_aaj` et `plg_content_aaj` ; le module et le bouton d'éditeur restent en 1.0.0. Le client Creators API et le SDK d'Amazon sont identiques entre AAWP 5.1.2 et 5.1.3 ; les corrections API ci-dessous alignent AAJ sur le SDK officiel 1.3.0.

### Ajouté

- Keyword Auto Linker : des mots-clés choisis deviennent des liens affiliés (page produit d'un ASIN ou recherche Amazon). Page *AAJ → Keywords*, onglet *Settings → Auto Linker* (limite par mot-clé, plafond par article, titres, listes de blog, modules personnalisés, `target`, `rel`, classe CSS). Les liens existants, titres, blocs de code et shortcodes `{aaj}` ne sont pas modifiés. Nouvelle table `#__aaj_keywords`.

### Sécurité

- L'attribut `template` d'un shortcode n'accepte plus qu'un nom simple : `template="../..."` permettait d'inclure n'importe quel fichier PHP du serveur (équivalent du correctif AAWP 5.1.3).
- Les ASIN des shortcodes doivent avoir le format Amazon (10 caractères alphanumériques) : un ASIN forgé pouvait injecter du HTML dans la fiche de repli.

### Corrigé

- En-tête `Authorization` : la version des identifiants est envoyée aussi en v3 (`Bearer <jeton>, Version 3.x`), comme le SDK officiel.
- Requêtes `getItems` / `searchItems` limitées aux champs des modèles du SDK : `itemIdType`, `marketplace` et `partnerType` ne sont plus envoyés (la marketplace passe par l'en-tête `x-marketplace`).
- Jeton v2 : identifiants dans le corps de la requête, comme le SDK.
- *Test Connection* fait un vrai appel SearchItems au lieu de vérifier seulement le jeton.

### Modifié

- Mise à jour du schéma de base via `admin/sql/updates/mysql`.
- `tests/check_api.php` vérifie aussi les requêtes envoyées, l'en-tête et l'Auto Linker, et refuse de tourner si les assertions PHP sont désactivées.

## [1.0.1] - 2026-11-03

Alignement sur AAWP 5.1.2 (corrections Creators API). Concerne `com_aaj` et `plg_content_aaj` ; le module et le bouton d'éditeur restent en 1.0.0.

### Corrigé

- Listes meilleures ventes / nouveautés : passage par `SearchItems` avec pagination `itemPage` et tri `NewestArrivals`. `GetBrowseNodes` ne fournit pas de ressource « top sellers » ni « new releases ».
- Lecture des produits alignée sur les modèles du SDK Creators API : `price.money`, `price.savings`, `price.savingBasis`, `customerReviews.count`.
- Disponibilité : prise en compte du premier listing qui en indique une, les statuts `IN_STOCK*` donnent « en stock ».
- Détection Prime revue.
- `getItems` garde les produits valides quand la réponse contient aussi des erreurs partielles.
- Version des identifiants déduite de leur format (`amzn...` = v3 Login with Amazon, sinon v2 Cognito).
- Plus d'écriture des colonnes `binding` et `product_group`, absentes du schéma d'installation.

### Sécurité

- Le point d'entrée d'administration vérifie la permission `core.manage`.

### Ajouté

- Attribut `keywords` pour les shortcodes de listes (alias de `category`).
- Autotest `tests/check_api.php`, exécutable sans Joomla.
- Paquets installables dans `dist/`.

### Modifié

- Textes de l'interface : mentions de la PA-API remplacées par la Creators API.

## [1.0.0]

Première version : composant `com_aaj`, plugin de contenu, bouton d'éditeur et module.

[1.0.7]: https://github.com/Dano7762/amazon-affiliate-joomla/compare/v1.0.6...v1.0.7
[1.0.6]: https://github.com/Dano7762/amazon-affiliate-joomla/compare/v1.0.5...v1.0.6
[1.0.5]: https://github.com/Dano7762/amazon-affiliate-joomla/compare/v1.0.4...v1.0.5
[1.0.4]: https://github.com/Dano7762/amazon-affiliate-joomla/compare/v1.0.3...v1.0.4
[1.0.3]: https://github.com/Dano7762/amazon-affiliate-joomla/compare/v1.0.2...v1.0.3
[1.0.2]: https://github.com/Dano7762/amazon-affiliate-joomla/compare/v1.0.1...v1.0.2
[1.0.1]: https://github.com/Dano7762/amazon-affiliate-joomla/compare/f7f5a32...042c0b5
[1.0.0]: https://github.com/Dano7762/amazon-affiliate-joomla/commit/f7f5a32
