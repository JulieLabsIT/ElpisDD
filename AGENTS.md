<!--
    ElpisDD — AGENTS.md
    Décrit les conventions de contribution et les procédures de vérification du projet.
    Révision du 2026-12-22 · Date de publication à définir.
    Copyright © 2026 Julie Brindejont. Tous droits réservés.
    Licence propriétaire. Voir LICENSE à la racine du dépôt.
-->

# Guide de contribution au dépôt

## Langue de travail

- Communiquez exclusivement en français avec l’utilisateur lors de chaque session. Cette règle couvre tous les échanges, explications et comptes rendus.
- Rédigez la documentation et les commentaires du code en français.
- Respectez les conventions du projet pour les noms de classes, de méthodes, de variables et de fichiers.
- Conservez les termes techniques anglais lorsque c’est pertinent.

## Structure du projet

ElpisDD utilise Symfony 7.4 pour organiser les sessions de Donjons Sans Fond de Final Fantasy XIV. Dans `app/`, placez les classes PHP dans `src/`, les contrôleurs dans `src/Controller/`, la configuration Symfony dans `config/` et les vues Twig dans `templates/`. Réutilisez les gabarits et fragments communs. Rangez les prototypes statiques dans `prototypes/` et les ressources web dans `public/assets/`.

À la racine, `docker/` contient la configuration PHP et Nginx. Utilisez `database/migrations/` pour les modifications du schéma et `database/seeds/` pour les données initiales.

## Développement local et compilation

Avant de lancer Docker Compose, vérifiez la présence des réseaux externes `proxy` et `labspace` et du fichier de mot de passe de la base référencé dans `compose.yml`. Gardez les identifiants hors de Git.

Depuis la racine, exécutez ces commandes dans l’ordre.

1. `docker compose up -d --build php nginx` construit les images et démarre les services web.
2. `bash scripts/prepare.sh` installe les dépendances Composer et npm, publie les ressources frontend, vide le cache Symfony et vérifie le noyau.

### Styles de l’application

Modifiez les sources dans `app/assets/scss/`. Le point d’entrée `elpisdd.scss` charge les modules avec `@use`. Répartissez les styles entre `abstracts/` (variables et mixins), `base/`, `layouts/`, `components/` et `pages/`. Placez les adaptations responsive avec le composant concerné.

| Opération | Commande depuis la racine |
|---|---|
| Compiler le SCSS applicatif | `bash scripts/update-css.sh` |
| Surveiller les sources | `bash scripts/update-css.sh --watch` |
| Publier Bootstrap, Bootstrap Icons, les styles et le JavaScript | `docker compose run --rm node npm run build` |
| Produire un CSS compressé au même emplacement | `docker compose run --rm node npm run build:scss:prod` |

Après toute modification des styles applicatifs, recompilez et vérifiez le résultat. Incluez le CSS standard généré dans `app/public/assets/css/elpisdd.css` avec ses sources lors du commit. Ne modifiez jamais manuellement ce fichier ni les ressources générées dans `app/public/assets/vendor/`.

### JavaScript de l’application

- Placez les modules dans `app/assets/js/components/` et importez-les dans `app/assets/js/elpisdd.js`. Bootstrap est déjà chargé par le gabarit de base avant le script applicatif différé.
- Compilez avec `docker compose run --rm node npm run build:js`. Versionnez les sources et le résultat standard `app/public/assets/js/elpisdd.js` sans modifier ce dernier à la main. Utilisez `watch:js` pendant le développement et `build:js:prod` pour la version minifiée.
- Vérifiez les comportements au clavier et au pointeur dans les deux profils. En mode visiteur, le bouton du profil est absent.

### Palette de couleurs

- Centralisez les couleurs de l’application dans `app/assets/scss/abstracts/_variables.scss`. Pour un exemple sur `/codex`, modifiez uniquement la palette du miroir dans `app/assets/scss/codex/abstracts/_variables.scss`.
- Réutilisez en priorité les propriétés CSS `--elpis-*` existantes. Si une couleur manque, ajoutez-la dans la palette concernée avec un nom explicite et un commentaire en français décrivant son usage.
- Dans les autres modules SCSS, utilisez `var(--elpis-…)` pour les couleurs, y compris dans les dégradés, bordures, ombres et états interactifs. Évitez aussi les couleurs codées en dur dans Twig et PHP, notamment pour les rôles.
- Pour obtenir une nuance intermédiaire ou une transparence, privilégiez `color-mix()` à partir de la palette. Par exemple, `color-mix(in srgb, var(--elpis-plum-light) 40%, transparent)` donne un prune clair à 40 % d’opacité.
- Après compilation, vérifiez que les variables utilisées sont définies et que le contraste reste lisible dans les différents états de l’interface.

## Style et nommage

Respectez `app/.editorconfig` avec quatre espaces par niveau, l’encodage UTF-8, les fins de ligne LF et un saut de ligne final. Appliquez PSR-12 en PHP. Alignez les espaces de noms PSR-4 sur les chemins, comme `App\Controller\DashboardController` pour `app/src/Controller/DashboardController.php`. Lancez `docker compose exec php composer cs:fix` puis vérifiez les corrections automatiques de style.

Utilisez `elpis-` pour les classes du projet, `--elpis-` pour les propriétés personnalisées CSS et `$elpis-` pour les variables SCSS du projet. Nommez les modules SCSS comme `_stat-card.scss` et les fragments Twig comme `_stat_card.html.twig`.

### En-têtes et commentaires

- Pour les fichiers sources du projet dont le format accepte les commentaires, reprenez l’en-tête existant avec le nom du fichier, son rôle, sa date de révision au format `AAAA-MM-JJ` et la mention de licence propriétaire conforme à [LICENSE](LICENSE). Conservez les directives de début de fichier à leur emplacement.
- Distinguez la date de révision de la date de publication. Laissez cette dernière à définir tant qu’aucune publication n’est confirmée.
- Documentez en français l’effet de chaque déclaration SCSS et la raison de son emploi. Utilisez `//` pour exclure ces explications du CSS compilé.
- Dans Twig, utilisez `{# … #}` pour expliquer les données attendues, les calculs et les choix de présentation utiles à la maintenance. Dans le code PHP, expliquez les décisions qui ne ressortent pas directement du code.

## Tests et qualité

Dans `app/tests/Functional/Controller/`, faites hériter les tests fonctionnels des contrôleurs de `WebTestCase` de Symfony. Nommez les fichiers `*Test.php` et choisissez des méthodes descriptives comme `testDashboardAccessible`. Pour toute vue modifiée, vérifiez le statut HTTP et le contenu pertinent.

Lancez PHPUnit avec `docker compose exec php composer test`. Les avertissements, notices et dépréciations font échouer la suite. Aucun seuil de couverture n’est configuré. Avant soumission, lancez `docker compose exec php composer quality` pour PHP_CodeSniffer, PHPStan niveau 8 et PHPUnit.

Pour les changements Twig, lancez `docker compose exec php php bin/console lint:twig templates`. Pour les changements visuels, vérifiez le rendu sur ordinateur, tablette et smartphone ainsi que la navigation au clavier. Précisez les vérifications impossibles à réaliser.

## Documentation, commits et pull requests

Avant de préparer un commit, examinez les modifications indexées avec `git diff --cached` et vérifiez si les documents suivants nécessitent une mise à jour.

| Document | Points à vérifier |
|---|---|
| [README.md](README.md) | Installation, commandes, architecture et état du projet |
| [CHANGELOG.md](CHANGELOG.md) | Évolutions significatives sous « Non publié » jusqu’à la publication |
| [Roadmap.md](Roadmap.md) | Avancement réel des travaux et validations restantes |
| `AGENTS.md` | Conventions et méthodes de travail adoptées |

Comme dans les commits récents, indiquez le type, une portée facultative et un résumé à l’impératif, par exemple `feat(dev): automate environment setup`. Décrivez la modification, liez les tickets associés, précisez les contrôles effectués et joignez des captures d’écran pour les changements visibles de l’interface.

## Communication et comportement

- Préserver les modifications existantes de l’utilisateur, y compris celles déjà indexées.
- Expliquer les modifications importantes avant leur réalisation.
- Privilégier les modifications progressives et ciblées.
- Ne pas effectuer de refactorisation sans justification.
- Ne pas modifier les fonctionnalités en dehors du périmètre demandé.
- Respecter les décisions architecturales existantes.
- Signaler les problèmes détectés sans les corriger automatiquement
  lorsqu'ils sont hors du périmètre demandé.
- Ne pas effectuer de commit ou de push sans autorisation explicite.

## Sécurité et infrastructure

- Limiter les interventions au répertoire du projet ElpisDD.
- Ne jamais utiliser sudo sans autorisation explicite.
- Ne jamais consulter, afficher ou modifier les secrets Docker.
- Ne pas intervenir sur les autres projets hébergés sur DockerHost.
- Ne pas arrêter ou redémarrer les services partagés.
- Demander une autorisation avant toute modification des réseaux Docker.
- Demander une autorisation avant toute modification de la base
  de données ou de son schéma.
- Ne jamais exécuter de commande destructive sans autorisation.
- Respecter les permissions et les propriétaires des fichiers.
- Ne pas utiliser chmod 777 pour résoudre un problème de permissions.

## Architecture applicative

- Respecter l'architecture MVC de Symfony.
- Limiter les contrôleurs à la gestion des requêtes et réponses HTTP.
- Placer la logique métier dans des services dédiés.
- Utiliser l'injection de dépendances.
- Privilégier le typage strict en PHP.
- Éviter la duplication de code.
- Séparer la logique métier de la présentation.
- Privilégier les composants réutilisables.
- Ne pas introduire de nouvelle dépendance sans justification.

## Interface utilisateur

- Utiliser Bootstrap 5 et Bootstrap Icons.
- Respecter l'identité visuelle des Gardiens d'Elpis.
- Conserver la palette sombre existante et les variables CSS `--elpis-*`.
- Privilégier les composants Bootstrap avant de créer du CSS spécifique.
- Éviter les styles CSS directement intégrés aux éléments HTML.
- Utiliser les héritages et les fragments Twig.
- Garantir une interface responsive sur ordinateur, tablette
  et smartphone.
- Respecter les principes d'accessibilité.
- Ne pas modifier l'identité visuelle sans autorisation.

## Méthodologie de développement

Pour chaque évolution significative, suivre les étapes ci-dessous.

1. Analyser l'existant.
2. Présenter la solution envisagée.
3. Identifier les fichiers concernés.
4. Attendre la validation de l'utilisateur.
5. Implémenter la solution.
6. Exécuter les vérifications pertinentes.
7. Présenter un compte rendu des modifications.

Ne pas anticiper les prochaines étapes sans instruction.
L'utilisateur reste décisionnaire de l'architecture du projet.

## Espace de travail pour Codex et ChatGPT

### Créer ou reprendre un exemple sur `/codex`

1. Depuis la racine, vérifiez l’état du miroir avec `bash scripts/clean-codex.sh --dry-run`. Cette simulation liste les cibles présentes sans les supprimer. Git ignore les copies locales, donc `git status` ne suffit pas pour repérer les essais en cours.
2. Si le miroir est absent, lancez `bash scripts/build-codex.sh` avant de créer l’exemple. Utilisez ce script pour générer les vues, le SCSS, le JavaScript, le contrôleur et le test à partir du dashboard officiel. Les [prérequis du miroir](README.md#prévisualisation-sur-codex) figurent dans le README.
3. Si un aperçu existe, examinez les fichiers et poursuivez le travail dans les copies. Si le miroir est incomplet ou doit être actualisé, signalez les essais concernés avant de proposer une reconstruction. N’ajoutez jamais automatiquement `--force` après un refus du script.
4. Réalisez la proposition dans le miroir. Gardez les modifications hors du dashboard officiel et de `app/assets/scss/elpisdd.scss`. Utilisez des données fictives identifiées comme telles.
5. Après une modification SCSS, lancez `bash scripts/update-css.sh --sample`. Pour surveiller un miroir existant, utilisez `bash scripts/update-css.sh --sample --watch` ou `-s -w`. Vérifiez le contenu de `/codex` et assurez-vous que `/` conserve le rendu validé.
6. Pour le JavaScript du miroir, utilisez `docker compose run --rm node npm run build:js:sample` ou `watch:js:sample` dans un second terminal. La surveillance de `build-codex.sh --watch` concerne le SCSS uniquement.

### Emplacements générés

| Emplacement | Rôle |
|---|---|
| `app/src/Controller/CodexSampleHtmlController.php` | Copie adaptée du contrôleur du dashboard pour la route `/codex`. |
| `app/templates/codex.html.twig` | Point d’entrée qui hérite de `codex/dashboard/index.html.twig`. |
| `app/templates/codex/` | Copies des gabarits et fragments Twig. Utilisez les chemins `codex/…` pour les inclusions locales. |
| `app/assets/scss/codex/` | Copies des modules SCSS. Chargez les variantes locales dans `elpisdd-sample.scss`. |
| `app/assets/js/codex/` | Copies des modules JavaScript et point d’entrée `elpisdd-sample.js`. |
| `app/public/assets/js/elpisdd-sample.js` | Script compilé par esbuild pour le miroir. |
| `app/public/assets/js/elpisdd-sample.js.map` | Carte des sources facultative créée par la surveillance. |
| `app/public/assets/css/elpisdd-sample.css` | Résultat de la compilation dédié à `/codex`. Ne le modifiez pas à la main. |
| `app/tests/Functional/Controller/CodexSampleHtmlControllerTest.php` | Test de l’aperçu, dérivé du test du dashboard. |

Ne forcez pas l’ajout de ces fichiers à Git. Les trois scripts de gestion dans `scripts/` sont versionnés. Le dossier `.codex/` conserve les références et les échanges indépendamment du miroir.

### Navigation et contrôles du miroir

- Définissez les entrées et leur état actif dans `NavbarService`. L’extension `NavbarExtension` expose `navbar_entries(app.current_route)` à Twig. Le fragment de navigation lit `apercu` et transmet `visiteur` au menu du compte.
- Conservez la navigation dans `partials/_navbar.html.twig` et le menu du compte dans `partials/_navbar_login.html.twig`. Dans le miroir, utilisez les copies sous `codex/partials/`.
- Vérifiez que l’entrée Accueil pointe vers `/` (`app_dashboard`) sur le dashboard et vers `/codex` (`app_codex`) dans le miroir. Utilisez `mobile_primary` pour conserver Accueil dans la barre quelle que soit sa route. Le fragment `_navbar_entry.html.twig` sert à la barre et au panneau `_navbar_mobile_menu.html.twig`. Contrôlez `aria-current="page"` séparément dans chaque liste. Une seule copie de la page active doit être visible quand le panneau est ouvert.
- Testez les deux états de démonstration. Depuis `/codex`, Déconnexion doit ouvrir `/codex?apercu=visiteur` et Connexion Discord doit ramener à `/codex`. Le lien Participants conserve la route officielle `app_participants` et transmet `apercu=visiteur` en mode visiteur.
- Vérifiez la fermeture mutuelle du panneau et du profil, le clic extérieur, Échap avec retour du focus sur Menu et le passage à 992 px.
- Sous le point de rupture Bootstrap `lg` (992 px), vérifiez que la barre fixe en bas laisse le dernier contenu accessible et que le menu du compte reste utilisable.
- Vérifiez que le miroir charge `elpisdd-sample.css` et `elpisdd-sample.js` et exclut `elpisdd.css` et `elpisdd.js`. Les assertions doivent accepter les URL avec ou sans paramètre de version `?v=…`.

### Maintenance du générateur

Lors d’une modification du contrôleur du dashboard, de son test, de l’appel à `navbar_entries()` ou des références Twig aux routes, aux styles et aux scripts, vérifiez les substitutions de `prepare_php()` et de `prepare()` dans `scripts/codex_environment.py`. Si le miroir contient des essais, contrôlez la génération dans un dossier temporaire sans remplacer les copies actives. Distinguez ce contrôle des tests HTTP et PHPUnit sur le miroir installé.

### Reconstruction et nettoyage

- `bash scripts/build-codex.sh --force` remplace les cibles du miroir par un nouvel instantané du dashboard officiel. `bash scripts/clean-codex.sh` retire ces cibles, y compris la route et son test. Ces opérations effacent les essais locaux. Ne les lancez qu’avec l’autorisation explicite de l’utilisateur.
- Avant une opération destructive, examinez la simulation et préservez les travaux à conserver. Arrêtez les surveillances SCSS et JavaScript du miroir avant sa reconstruction ou son nettoyage.
- Après un nettoyage demandé, vérifiez que `/codex` répond en HTTP 404, que `/` répond en HTTP 200 et que les tests restants passent. Conservez l’aperçu pour la revue tant que l’utilisateur n’a pas demandé sa suppression.

### Échanges et validation

- Utilisez `.codex/images/` pour les références graphiques et `.codex/Echanges.md` pour discuter des changements importants.
- Placez les propositions de modifications techniques dans `.codex/Codes/` en reproduisant l’arborescence du dépôt. Gardez `.codex/` hors de Git.
- Présentez l’exemple sur `/codex` et attendez la validation explicite de l’utilisateur avant de l’intégrer aux fichiers définitifs.
- Après accord, comparez les propositions aux fichiers actuels pour préserver les retouches de l’utilisateur. Intégrez uniquement les éléments validés, recompilez les styles concernés et vérifiez la page réelle.
