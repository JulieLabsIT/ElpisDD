<!--
    ElpisDD — README.md
    Présente le projet, son installation et les commandes de développement.
    Révision du 2026-12-22 · Date de publication à définir.
    Copyright © 2026 Julie Brindejont. Tous droits réservés.
    Licence propriétaire. Voir LICENSE à la racine du dépôt.
-->

# ElpisDD — Donjons Sans Fond

Application web communautaire destinée à l'organisation des activités liées aux donjons sans fond de FINAL FANTASY XIV, au sein de la compagnie libre « Les Gardiens d'Elpis ».

![Statut](https://img.shields.io/badge/Statut-En%20développement-orange)
![PHP](https://img.shields.io/badge/PHP-777BB4?logo=php&logoColor=white)
![Symfony 7.4 LTS](https://img.shields.io/badge/Symfony-7.4%20LTS-000000?logo=symfony&logoColor=white)
![Twig](https://img.shields.io/badge/Twig-8BC34A?logo=twig&logoColor=white)
![PostgreSQL](https://img.shields.io/badge/PostgreSQL-4169E1?logo=postgresql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-7952B3?logo=bootstrap&logoColor=white)
![SCSS](https://img.shields.io/badge/SCSS-CC6699?logo=sass&logoColor=white)
![Docker](https://img.shields.io/badge/Docker-2496ED?logo=docker&logoColor=white)
![Licence](https://img.shields.io/badge/Licence-Propriétaire-red)

## 1. Présentation du projet

ElpisDD est né d'un besoin d'organisation des activités communautaires autour des donjons sans fond de FINAL FANTASY XIV, notamment du Palais des Morts.

L'application a pour vocation de centraliser les informations nécessaires à l'organisation des participants, à la constitution des équipes et à la planification des sessions de jeu.

Elle vise à proposer une interface intuitive, responsive et évolutive, accessible depuis un ordinateur, une tablette ou un smartphone.

## 2. Objectifs

- Centraliser les inscriptions des participants.
- Gérer les personnages et les rôles joués.
- Recenser les disponibilités individuelles.
- Suivre l'expérience et la progression des participants.
- Faciliter la constitution d'équipes fixes.
- Organiser les remplacements et les renforts.
- Planifier les sessions de jeu.
- Prendre en compte les contraintes individuelles et communautaires.
- Fournir un tableau de bord synthétique.
- Faciliter les interactions entre les participants et les organisateurs.

## 3. Environnement technique

### Infrastructure

| Technologie | Utilisation |
|---|---|
| Debian | Système d'exploitation hôte |
| Docker | Conteneurisation |
| Docker Compose | Orchestration des conteneurs |
| Traefik | Reverse proxy |
| Nginx | Serveur web |

### Backend

| Technologie | Utilisation | Statut |
|---|---|---|
| PHP | Développement applicatif | En place |
| Composer | Gestion des dépendances | En place |
| PostgreSQL | Serveur de base de données | Disponible, intégration applicative prévue |
| Symfony 7.4 LTS | Framework applicatif | En place |
| Doctrine ORM | Couche d'accès aux données | Prévu |
| Twig | Moteur de templates | En place |

### Frontend

- HTML5
- SCSS compilé en CSS avec Dart Sass
- JavaScript
- Bootstrap 5.3 et Bootstrap Icons
- Interface responsive

### Intégrations externes envisagées

- Discord — Authentification et identification des utilisateurs via OAuth2.
- Lodestone — Consultation et vérification des informations relatives aux personnages.

### Outils de développement

- Visual Studio Code
- Git
- Composer
- Xdebug
- Node.js 24 et npm via Docker Compose
- PHP_CodeSniffer, PHPStan niveau 8 et PHPUnit

## 4. Architecture applicative

ElpisDD suit une architecture MVC avec Symfony et Twig.

| Répertoire | Contenu |
|---|---|
| `app/src/Controller/` | Contrôleurs HTTP |
| `app/src/Services/` | Services applicatifs, dont `NavbarService` |
| `app/src/Twig/` | Extensions Twig, dont `NavbarExtension` |
| `app/templates/` | Gabarits, pages et composants Twig |
| `app/assets/js/` | Modules JavaScript assemblés par esbuild |
| `app/assets/scss/` | Sources des styles |
| `app/public/assets/` | CSS et JavaScript compilés, images et bibliothèques publiées |
| `app/tests/Unit/Services/` | Tests unitaires des services |
| `app/tests/Functional/Controller/` | Tests fonctionnels des pages |

## 5. État du projet

Le tableau de bord (`/`) affiche quatre indicateurs, les disponibilités par rôle, l'expérience des participants, les prochaines sessions et la progression des équipes. En développement, un miroir local facultatif permet de tester des variantes du tableau de bord sur `/codex`.

La page Participants (`/participants`) partage la navigation du tableau de bord. Son contenu reste à créer. À partir de 992 px, la barre propose les liens Accueil et Participants. Sous ce seuil, la barre fixe en bas de l’écran regroupe Accueil, Menu et Profil ou Connexion. Le bouton Menu ouvre une grille qui donne accès à Participants. Échap ferme la grille et ramène le focus sur Menu. Les entrées Équipes, Planning et Statistiques sont encore désactivées.

Pour essayer le menu du compte, ouvrir `/?apercu=visiteur` ou choisir **Déconnexion**. Le bouton **Connexion Discord** rétablit l’affichage connecté de démonstration. Les données restent fictives. L’authentification Discord et la persistance avec Doctrine restent à développer.

`NavbarService` définit les liens, les libellés, les icônes et leurs variantes mobiles. Il identifie la page active à partir du nom exact de la route. L’extension Twig `NavbarExtension` expose ce service via `navbar_entries(app.current_route)`.

Le fragment `partials/_navbar.html.twig` lit le paramètre `apercu` dans la requête Symfony, le conserve dans les liens en mode visiteur et transmet `visiteur` au menu du compte. Les contrôleurs des pages n’ont aucune donnée de navigation à fournir.

## 6. Développement local

### Prérequis

L'environnement cible est DockerHost sur LabSpace. Depuis la racine du dépôt, disposer de Bash, Git, Docker et du plugin Docker Compose.

- Vérifier les réseaux externes avec `docker network inspect proxy labspace`.
- Configurer `HOST_USERNAME`, `HOST_UID`, `HOST_GROUPNAME` et `HOST_GID` dans le fichier local `.env` à la racine.
- Vérifier la présence du fichier de mot de passe PostgreSQL référencé dans [compose.yml](compose.yml). Garder les identifiants hors de Git.
- Pour accéder à l'application via Traefik, le nom `elpisdd.intra.lan` doit pointer vers le proxy.

### Démarrage

Exécuter les commandes dans cet ordre depuis la racine du dépôt.

```bash
docker compose up -d --build php nginx
bash scripts/prepare.sh
```

Le [script de préparation](scripts/prepare.sh) installe les dépendances Composer et npm, publie Bootstrap et ses icônes, compile les styles et le JavaScript, vide le cache Symfony et vérifie le noyau. Ouvrir ensuite [le tableau de bord](http://elpisdd.intra.lan/).

### Styles et ressources

Modifier les modules dans [app/assets/scss/](app/assets/scss/). Le point d'entrée [elpisdd.scss](app/assets/scss/elpisdd.scss) charge les styles communs avant les pages. Les classes utilisent le préfixe `elpis-` et les propriétés personnalisées `--elpis-`.

Le fichier `app/public/assets/css/elpisdd.css` est généré et versionné. Après une modification des styles applicatifs, le recompiler et inclure le résultat dans le même commit.

Importer les composants JavaScript dans `app/assets/js/elpisdd.js`. Versionner le fichier standard compilé `app/public/assets/js/elpisdd.js` avec les sources. La surveillance produit aussi une carte des sources ignorée par Git.

| Besoin | Commande depuis la racine |
|---|---|
| Compiler le JavaScript | `docker compose run --rm node npm run build:js` |
| Surveiller le JavaScript | `docker compose run --rm node npm run watch:js` |
| Minifier le JavaScript | `docker compose run --rm node npm run build:js:prod` |
| Recompiler les styles | `bash scripts/update-css.sh` |
| Surveiller les modifications jusqu'à Ctrl+C | `bash scripts/update-css.sh --watch` |
| Produire un CSS compressé au même emplacement | `docker compose run --rm node npm run build:scss:prod` |
| Republier Bootstrap, les icônes, le CSS et le JavaScript | `docker compose run --rm node npm run build` |

### Prévisualisation sur /codex

Après un clonage, `/codex` répond en HTTP 404 jusqu’à la création du miroir. Pour essayer une variante du tableau de bord, préparer l’application comme indiqué ci-dessus, puis lancer depuis la racine du dépôt sous Linux, avec Bash et Python 3.

```bash
bash scripts/build-codex.sh
```

Ouvrir [l’aperçu](http://elpisdd.intra.lan/codex) et [l’accueil](http://elpisdd.intra.lan/) dans deux onglets. Les deux pages doivent répondre en HTTP 200. Pour créer le miroir et surveiller immédiatement les styles, ajouter `--watch` à la commande de création.

Le [module Python](scripts/codex_environment.py) copie les templates Twig et les modules SCSS et JavaScript, adapte le contrôleur du dashboard et son test, puis compile les deux ressources. Il utilise npm, Sass et esbuild locaux s’ils sont disponibles, sinon le service Node.js de Docker Compose. Les commandes Symfony utilisent PHP local s’il est disponible, sinon le conteneur actif `elpisdd-php`. La création et le nettoyage actualisent les caches `dev` et `test`.

#### Modifier un aperçu existant

Le miroir correspond à l’état du dashboard au moment de la création. Modifier les vues dans `app/templates/codex/` et les styles dans `app/assets/scss/codex/`. Leurs points d’entrée sont `app/templates/codex.html.twig` et `app/assets/scss/codex/elpisdd-sample.scss`. Le JavaScript du miroir se trouve dans `app/assets/js/codex/`. esbuild assemble `elpisdd-sample.js` dans `app/public/assets/js/`. Les images et les bibliothèques tierces restent partagées.

Dans un miroir généré avec le script actuel, Accueil et les actions du compte restent sur `/codex`. Le lien Participants quitte le miroir pour ouvrir `/participants`. En mode visiteur, il conserve `?apercu=visiteur`.

| Besoin | Commande depuis la racine |
|---|---|
| Compiler le JavaScript du miroir | `docker compose run --rm node npm run build:js:sample` |
| Surveiller le JavaScript du miroir | `docker compose run --rm node npm run watch:js:sample` |
| Compiler uniquement les styles de l’aperçu | `bash scripts/update-css.sh --sample` |
| Surveiller les styles jusqu’à Ctrl+C | `bash scripts/update-css.sh --sample --watch` |
| Republier aussi Bootstrap et Bootstrap Icons | `docker compose run --rm node npm run build:sample` |
| Afficher les cibles du nettoyage sans les supprimer | `bash scripts/clean-codex.sh --dry-run` |

Les options courtes `-s -w` de `update-css.sh` sont équivalentes à `--sample --watch`. Une recompilation conserve les modifications locales et utilise les sources du miroir.

#### Reconstruire ou supprimer le miroir

**Les essais sont ignorés par Git.** Sauvegarder les modifications à conserver en dehors des cibles indiquées par `--dry-run`, puis arrêter la surveillance. La commande de création refuse d’écraser un aperçu existant par défaut.

- `bash scripts/build-codex.sh --force` remplace les copies locales à partir des sources actuelles de l’application.
- `bash scripts/clean-codex.sh` supprime les vues, les styles, les scripts de démonstration et leur éventuelle carte des sources, le contrôleur et son test. La route `/codex` revient en HTTP 404 et l’accueil reste disponible. Relancer `bash scripts/build-codex.sh` pour créer un nouvel aperçu.

### Contrôles qualité

```bash
docker compose exec php php bin/console lint:twig templates
docker compose exec php composer quality
```

La commande `composer quality` enchaîne PHP_CodeSniffer, PHPStan et PHPUnit. Pour lancer uniquement les tests, utiliser `docker compose exec php composer test`.

### Nettoyage facultatif

Le [script de nettoyage](scripts/clean.sh) supprime des fichiers locaux. Conserver les journaux utiles avant de le lancer.

- `bash scripts/clean.sh` supprime le cache Symfony, les journaux et `app/config/reference.php`.
- `bash scripts/clean.sh --full` supprime en plus les dépendances Composer et npm et les ressources de `app/public/assets/vendor/`. Relancer ensuite `bash scripts/prepare.sh` avec le conteneur PHP démarré.

## 7. Suivi du projet

Consulter la [feuille de route](Roadmap.md) pour les travaux prévus et le [journal des modifications](CHANGELOG.md) pour les évolutions intégrées.

## 8. Auteur

**Julie Brindejont**

Conception, développement et administration de l'application ElpisDD.

Projet réalisé dans le cadre des activités communautaires de la compagnie libre « Les Gardiens d'Elpis ».

## 9. Licence

Copyright © 2026 Julie Brindejont.

Tous droits réservés.

ElpisDD est une application propriétaire. Aucune licence publique de redistribution ou de modification du code source original n'est accordée.

Pour plus d'informations, consulter le fichier [LICENSE](LICENSE).

## 10. Mentions légales

FINAL FANTASY XIV et les éléments qui en sont issus appartiennent à SQUARE ENIX et à leurs titulaires de droits respectifs.

ElpisDD est un projet communautaire indépendant, non affilié à SQUARE ENIX.

Les bibliothèques et dépendances tierces restent soumises à leurs licences respectives.
