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
| Publier Bootstrap, Bootstrap Icons et les styles | `docker compose run --rm node npm run build` |
| Produire un CSS compressé au même emplacement | `docker compose run --rm node npm run build:scss:prod` |

Après toute modification des styles applicatifs, recompilez et vérifiez le résultat. Incluez le CSS standard généré dans `app/public/assets/css/elpisdd.css` avec ses sources lors du commit. Ne modifiez jamais manuellement ce fichier ni les ressources générées dans `app/public/assets/vendor/`.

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

### Prévisualisation graphique

La route `/codex` permet de présenter une page complète ou un composant isolé avant son intégration. La route `/` conserve le tableau de bord validé. Pour un exemple demandé, Codex peut écrire dans les emplacements de démonstration ci-dessous et créer les sous-dossiers nécessaires.

| Emplacement | Rôle |
|---|---|
| `app/templates/codex.html.twig` | Point d’entrée existant rendu par `CodexSampleHtmlController`. Assemblez ici les fragments à présenter. |
| `app/templates/codex/` | Fragments Twig propres aux exemples. |
| `app/assets/scss/codex/` | Modules SCSS réservés aux propositions graphiques. |
| `app/assets/scss/codex/elpisdd-sample.scss` | Point d’entrée des styles de démonstration. |
| `app/public/assets/css/elpisdd-sample.css` | Feuille compilée à charger uniquement sur `/codex`. |

Réutilisez les composants et les variables existants sans modifier les sources applicatives pendant la préparation de l’exemple. Organisez les fragments et les styles par `components/`, `layouts/` ou `pages/` selon les besoins. Utilisez des données fictives si nécessaire et identifiez-les comme telles.

Gardez les styles de démonstration hors de `app/assets/scss/elpisdd.scss`. Dans `elpisdd-sample.scss`, chargez les variantes après `@use '../elpisdd'` pour qu’elles s’appliquent uniquement à l’aperçu. Recompilez la feuille de démonstration après toute modification des styles qu’elle importe.

| Opération | Commande depuis la racine |
|---|---|
| Compiler les styles Codex | `bash scripts/update-css.sh --sample` |
| Surveiller les styles Codex | `bash scripts/update-css.sh --sample --watch` |
| Republier Bootstrap, ses icônes et les styles Codex | `docker compose run --rm node npm run build:sample` |

Les options courtes `-s` et `-w` sont cumulables. Le script appelle `build:scss:sample` ou `watch:scss:sample` selon le mode choisi.

### Échanges et validation

- Utilisez `.codex/images/` pour les références graphiques et `.codex/Echanges.md` pour discuter des changements importants.
- Placez les propositions de modifications techniques dans `.codex/Codes/` en reproduisant l’arborescence du dépôt. Gardez `.codex/` hors de Git.
- Présentez l’exemple sur `/codex` et attendez la validation explicite de l’utilisateur avant de l’intégrer aux fichiers définitifs.
- Après accord, comparez les propositions aux fichiers actuels pour préserver les retouches de l’utilisateur. Intégrez uniquement les éléments validés, recompilez les styles concernés et vérifiez la page réelle.
