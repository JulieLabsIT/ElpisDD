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

Pour actualiser Bootstrap et Bootstrap Icons, lancez `docker compose run --rm node npm run build`. Évitez de modifier les fichiers générés dans `app/public/assets/vendor/`.

## Style et nommage

Respectez `app/.editorconfig` avec quatre espaces par niveau, l’encodage UTF-8, les fins de ligne LF et un saut de ligne final. Appliquez PSR-12 en PHP. Alignez les espaces de noms PSR-4 sur les chemins, comme `App\Controller\DashboardController` pour `app/src/Controller/DashboardController.php`. Lancez `docker compose exec php composer cs:fix` puis vérifiez les corrections automatiques de style.

## Tests et qualité

Dans `app/tests/Functional/Controller/`, faites hériter les tests fonctionnels des contrôleurs de `WebTestCase` de Symfony. Nommez les fichiers `*Test.php` et choisissez des méthodes descriptives comme `testDashboardAccessible`. Pour toute vue modifiée, vérifiez le statut HTTP et le contenu pertinent.

Lancez PHPUnit avec `docker compose exec php composer test`. Les avertissements, notices et dépréciations font échouer la suite. Aucun seuil de couverture n’est configuré. Avant soumission, lancez `docker compose exec php composer quality` pour PHP_CodeSniffer, PHPStan niveau 8 et PHPUnit.

## Commits et pull requests

Comme dans les commits récents, indiquez le type, une portée facultative et un résumé à l’impératif, par exemple `feat(dev): automate environment setup`. Décrivez la modification, liez les tickets associés, précisez les contrôles effectués et joignez des captures d’écran pour les changements visibles de l’interface.

## Communication et comportement

- Communiquer exclusivement en français avec l'utilisateur.
- Expliquer les modifications importantes avant leur réalisation.
- Privilégier les modifications progressives et ciblées.
- Ne pas effectuer de refactorisation sans justification.
- Ne pas modifier les fonctionnalités en dehors du périmètre demandé.
- Respecter les décisions architecturales existantes.
- Signaler les problèmes détectés sans les corriger automatiquement
  lorsqu'ils sont hors du périmètre demandé.
- Ne pas effectuer de commit ou de push sans autorisation explicite.
- Priviligié `elpis-` comme début nom de variable des balise css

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
- Conserver la palette sombre existante et les variables CSS --elpis-*.
- Privilégier les composants Bootstrap avant de créer du CSS spécifique.
- Éviter les styles CSS directement intégrés aux éléments HTML.
- Utiliser les héritages et les fragments Twig.
- Garantir une interface responsive sur ordinateur, tablette
  et smartphone.
- Respecter les principes d'accessibilité.
- Ne pas modifier l'identité visuelle sans autorisation.

## Méthodologie de développement

Pour chaque évolution significative :

1. Analyser l'existant.
2. Présenter la solution envisagée.
3. Identifier les fichiers concernés.
4. Attendre la validation de l'utilisateur.
5. Implémenter la solution.
6. Exécuter les vérifications pertinentes.
7. Présenter un compte rendu des modifications.

Ne pas anticiper les prochaines étapes sans instruction.
L'utilisateur reste décisionnaire de l'architecture du projet.

# Les templates

## Template twig
codex aura la possibilité de crée des exemple `twig` dans le dossier `/app/templates/codex/` "autorisé en écriture pour codex"
Il pourras utilisé le fichier template finale `/app/templates/codex.html.twig` afin d'y inclure différent template que ce soit des Dev ou ceux généré par codex dans  `/app/templates/codex/`

## Template SCSS

Je porpose également un dossier pour codex dans ``
