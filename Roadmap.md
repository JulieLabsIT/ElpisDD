<!--
    ElpisDD — Roadmap.md
    Suit les étapes réalisées et les travaux à venir.
    Révision du 2026-12-22 · Date de publication à définir.
    Copyright © 2026 Julie Brindejont. Tous droits réservés.
    Licence propriétaire. Voir LICENSE à la racine du dépôt.
-->

# Roadmap — ElpisDD

[Présentation](README.md) · [Journal des modifications](CHANGELOG.md)

## Phase 1 — Infrastructure technique

- [x] Utilisation de la VM DockerHost sous Debian.
- [x] Mise à jour du système d'exploitation de la VM.
- [x] Mise en place d'un reverse proxy — Traefik.
- [x] Utilisation d'un serveur de base de données PostgreSQL existant.
- [x] Création de l'arborescence du projet ElpisDD.
- [x] Création des Dockerfiles Nginx et PHP.
- [x] Configuration de Docker Compose.
- [x] Configuration des réseaux Docker.
- [x] Configuration du nom de domaine interne `elpisdd.intra.lan`.
- [x] Mise en place des variables d'environnement.
- [x] Sécurisation du mot de passe PostgreSQL avec Docker Secrets.
- [x] Configuration des permissions d'accès au secret.
- [x] Validation de la connexion entre PHP et PostgreSQL.
- [x] Séparation de l'infrastructure Docker et du répertoire applicatif `app/`.
- [x] Adaptation des montages Docker à la nouvelle architecture.
- [x] Validation du fonctionnement de l'application après réorganisation.
- [x] Réorganisation des bind mounts Docker autour de la racine du dépôt.
- [x] Adaptation des chemins Nginx et FastCGI à la nouvelle organisation.
- [x] Simplification de la configuration Docker et suppression de la surcharge `compose.dev.yml`.
- [x] Validation de la stabilité des montages lors des changements de branche.
- [x] Montage de la configuration Nginx et restriction de l'accès direct au contrôleur frontal Symfony.

## Phase 2 — Environnement de développement

### 2.1. Configuration de l'environnement

#### 2.1.1. Environnement de développement et débogage

- [x] Configuration de VS Code avec Remote SSH.
- [x] Mise en place de Dev Containers.
- [x] Création de la configuration Docker spécifique au développement.
- [x] Installation et configuration de Xdebug côté PHP.
- [x] Identification et contournement du dysfonctionnement de la journalisation Xdebug.
- [x] Adaptation du Dev Container à la nouvelle arborescence.
- [x] Simplification de la configuration du Dev Container.
- [x] Validation du débogage avec les points d'arrêt.
- [x] Configuration du déclenchement de Xdebug à la demande.
- [x] Installation et configuration d'Intelephense.
- [x] Validation de l'autocomplétion et de l'indexation des dépendances Composer.

#### 2.1.2. Gestion des permissions

- [x] Configuration des permissions utilisateur du Dev Container.
- [x] Création d'un utilisateur non privilégié dans le conteneur PHP.
- [x] Harmonisation des UID/GID avec DockerHost et le groupe LabSpace.
- [x] Validation de l'exécution des commandes Symfony sans privilèges root.
- [x] Vérification complète des propriétaires et permissions des fichiers générés.

#### 2.1.3. Gestion des dépendances PHP

- [x] Installation et configuration de Composer.
- [x] Configuration de l'autoloading PSR-4.
- [x] Configuration de l'autoloading des tests.

#### 2.1.4. Conventions de développement PSR-12

- [x] Adoption des conventions de développement PSR-12.
- [x] Installation de PHP_CodeSniffer via Composer.
- [x] Installation de PHPCBF via Composer.
- [x] Configuration du fichier `phpcs.xml.dist`.
- [x] Intégration des commandes de vérification et de correction dans Composer.
- [x] Intégration de PHP_CodeSniffer dans le Dev Container.
- [x] Configuration du formatage du code PHP dans VS Code.
- [x] Validation de la détection des violations PSR-12.
- [x] Validation de la correction automatique avec PHPCBF.
- [x] Validation de la conformité du code applicatif.

#### 2.1.5. Analyse statique du code — PHPStan

- [x] Installation de PHPStan via Composer.
- [x] Installation de l'extension PHPStan pour Symfony.
- [x] Configuration du fichier `phpstan.dist.neon`.
- [x] Configuration du niveau de rigueur de l'analyse statique — niveau 8.
- [x] Intégration du conteneur de services Symfony.
- [x] Centralisation du cache PHPStan dans `var/cache/phpstan`.
- [x] Intégration de la commande d'analyse dans Composer.
- [x] Intégration de PHPStan dans le Dev Container.
- [x] Validation de la détection des erreurs de programmation.
- [x] Validation des diagnostics dans VS Code.
- [x] Validation de l'analyse statique du code applicatif.

#### 2.1.6. Tests automatisés — PHPUnit

- [x] Installation de PHPUnit via Composer.
- [x] Installation des composants de test Symfony.
- [x] Configuration de l'environnement Symfony `test`.
- [x] Configuration du fichier `phpunit.dist.xml`.
- [x] Organisation des répertoires de tests.
- [x] Centralisation du cache PHPUnit dans `var/cache/phpunit`.
- [x] Intégration des tests dans PHP_CodeSniffer.
- [x] Intégration des tests dans PHPStan.
- [x] Intégration de la commande de test dans Composer.
- [x] Intégration de PHPUnit dans le Dev Container.
- [x] Configuration de PHPUnit Test Explorer dans VS Code.
- [x] Restriction de la découverte automatique aux tests applicatifs.
- [x] Validation de la découverte automatique des tests.
- [x] Création du premier test fonctionnel du tableau de bord.
- [x] Vérification des indicateurs et des panneaux du tableau de bord.
- [x] Test fonctionnel de la page d'aperçu `/codex`.
- [x] Validation de l'exécution des tests en ligne de commande.
- [x] Validation de l'exécution des tests depuis VS Code.
- [x] Validation du débogage des tests PHPUnit avec Xdebug.

#### 2.1.7. Centralisation des contrôles qualité

- [x] Création de la commande `composer cs:check`.
- [x] Création de la commande `composer cs:fix`.
- [x] Création de la commande `composer analyse`.
- [x] Création de la commande `composer test`.
- [x] Création de la commande globale `composer quality`.
- [x] Validation de la chaîne complète de contrôle qualité.

### 2.2. Versionnement et documentation

- [x] Définition du nom de l'application — ElpisDD.
- [x] Définition du régime de licence — Propriétaire, tous droits réservés.
- [x] Configuration de la licence dans Composer.
- [x] Rédaction du fichier `LICENSE`.
- [x] Rédaction du fichier `README.md`.
- [x] Rédaction du fichier `Roadmap.md`.
- [x] Initialisation du dépôt Git local.
- [x] Configuration du fichier `.gitignore`.
- [x] Création du premier commit.
- [x] Choix de GitHub comme plateforme de versionnement distant.
- [x] Choix d'un dépôt public permettant la consultation des sources.
- [x] Validation de la configuration du dépôt GitHub.
- [x] Vérification de l'exclusion des fichiers et données sensibles.
- [x] Utilisation de branches `feature/*` pour isoler les évolutions.
- [ ] Formalisation de la stratégie de gestion des branches.
- [x] Mise en place des conventions Conventional Commits.
- [x] Publication de l'intégration Symfony et Twig sur GitHub.
- [x] Consolidation des règles du `.gitignore`.
- [x] Retrait de `app/config/reference.php` de l'index Git.
- [x] Validation finale des exclusions et de l'absence de secrets avant publication.
- [x] Publication de la branche `feature/environment-automation` sur GitHub.
- [x] Intégration du chantier d'automatisation dans `main`.
- [ ] Mise en place du versionnement sémantique (SemVer).
- [x] Mise en place du fichier `CHANGELOG.md`.

### 2.3. Automatisation et reproductibilité de l'environnement

- [x] Création du répertoire `scripts/`.
- [x] Création du script de nettoyage `scripts/clean.sh`.
- [x] Création du script de préparation `scripts/prepare.sh`.
- [x] Mise en place d'un service Node.js dédié à la construction du frontend.
- [x] Exécution des commandes npm dans un conteneur temporaire.
- [x] Adaptation des chemins de construction dans `app/package.json`.
- [x] Automatisation de l'installation des dépendances Composer.
- [x] Automatisation de l'installation des dépendances npm.
- [x] Automatisation de la publication des ressources Bootstrap et Bootstrap Icons.
- [x] Intégration de Dart Sass à la compilation npm et au script de préparation.
- [x] Ajout des commandes de surveillance et de compilation compressée du SCSS.
- [x] Compilation et surveillance séparées des styles de démonstration avec `scripts/update-css.sh --sample`.
- [x] Automatisation de la reconstruction du cache Symfony.
- [x] Validation de l'exécution complète du script `prepare.sh`.
- [ ] Validation complète du script `clean.sh`, y compris le mode `--full`.
- [ ] Validation du cycle nettoyage puis préparation de l'application.
- [ ] Validation de la préparation après un changement de branche ou un `git pull`.
- [ ] Validation d'une installation depuis un dépôt fraîchement cloné.
- [x] Documentation des scripts et des prérequis dans le README.
- [ ] Création ou actualisation du modèle `.env.example` pour Docker Compose.

## Phase 3 — Conception applicative

### 3.1. Analyse des besoins

- [ ] Finalisation du cahier des charges.
- [ ] Identification des fonctionnalités.
- [ ] Formalisation des règles métier.
- [ ] Définition des rôles et des permissions.
- [ ] Définition des règles de sécurité applicative.

### 3.2. Architecture logicielle

- [x] Choix d'une architecture monolithique modulaire.
- [x] Choix du modèle architectural MVC.
- [x] Choix du framework applicatif — Symfony.
- [x] Choix de Symfony 7.4 LTS.
- [x] Choix du moteur de templates — Twig.
- [x] Choix de Bootstrap pour les interfaces utilisateur.
- [x] Choix de PostgreSQL pour la persistance des données.
- [x] Choix de Doctrine ORM pour l'accès aux données.
- [x] Définition de l'arborescence applicative initiale.
- [ ] Formalisation et documentation de l'architecture logicielle.

### 3.3. Modélisation des données

- [ ] Identification des entités métier.
- [ ] Identification des relations entre les entités.
- [ ] Définition des contraintes d'intégrité.
- [ ] Conception du modèle conceptuel de données (MCD).
- [ ] Conception du modèle logique de données (MLD).
- [ ] Conception du modèle physique de données (MPD).
- [ ] Validation du modèle de données.

### 3.4. Identité visuelle et prototypage graphique

- [x] Définition de l'identité visuelle de l'application.
- [x] Création d'un thème graphique sombre.
- [x] Création du logo ElpisDD.
- [x] Création du favicon.
- [x] Création de la bannière graphique.
- [x] Intégration du logo dans la bannière.
- [x] Création d'une première interface de navigation.
- [x] Création d'une maquette du tableau de bord.
- [x] Intégration de données fictives.
- [x] Conception des indicateurs de participation.
- [x] Conception des indicateurs de disponibilité par rôle.
- [x] Prise en compte de la polyvalence des participants dans les indicateurs.
- [x] Conception des indicateurs d'expérience.
- [x] Conception des indicateurs de progression des équipes.
- [x] Conception de l'affichage des prochaines sessions.
- [x] Validation visuelle du premier prototype.
- [x] Refonte de la bannière, des cartes et des panneaux du tableau de bord.
- [x] Création d'une maquette du menu utilisateur.
- [ ] Définition des conventions graphiques.
- [ ] Validation complète de l'affichage sur ordinateur.
- [ ] Validation complète de l'affichage sur tablette.
- [ ] Validation complète de l'affichage sur smartphone.
- [ ] Conception des interfaces des autres modules fonctionnels.

## Phase 4 — Développement du socle applicatif

### 4.1. Intégration de Symfony

- [x] Réorganisation du répertoire applicatif `src/` vers `app/`.
- [x] Déplacement des fichiers Composer dans le répertoire applicatif.
- [x] Réorganisation des dépendances Composer.
- [x] Installation et configuration de Symfony Flex.
- [x] Installation de Symfony FrameworkBundle.
- [x] Installation de Symfony Runtime.
- [x] Installation de Symfony Console.
- [x] Installation de Symfony Dotenv.
- [x] Installation de Symfony YAML.
- [x] Application des recettes Symfony Flex.
- [x] Génération du squelette applicatif Symfony.
- [x] Harmonisation des composants Symfony vers la branche 7.4 LTS.
- [x] Validation du démarrage du Kernel Symfony.
- [x] Validation du fonctionnement de la console Symfony.
- [x] Mise en place du système de configuration Symfony.
- [x] Configuration de l'environnement de développement.
- [x] Correction de la syntaxe des fichiers dotenv Symfony.
- [x] Configuration de la variable `DEFAULT_URI`.
- [x] Validation de la reconstruction du cache Symfony avec l'utilisateur non privilégié.
- [x] Configuration du Front Controller `public/index.php`.
- [x] Mise en place du système de routage par attributs PHP.
- [x] Création du premier contrôleur — `DashboardController`.
- [x] Validation du routage Symfony.
- [x] Validation du fonctionnement de Symfony via HTTP.
- [x] Validation de l'accès à l'application via Traefik.
- [ ] Validation complète de la configuration de sécurité Nginx.
- [x] Configuration de l'environnement de test.
- [ ] Configuration de l'environnement de production.
- [ ] Validation des permissions d'écriture du cache Symfony par PHP-FPM.
- [ ] Validation de l'injection de dépendances.
- [ ] Personnalisation de la gestion des erreurs et des exceptions.
- [ ] Mise en place du système de journalisation applicative.
- [x] Validation du débogage Xdebug avec Symfony.

### 4.2. Intégration de Twig et du frontend

- [x] Installation et configuration de Twig.
- [x] Installation du composant Symfony Asset.
- [x] Intégration de Bootstrap.
- [x] Définition de l'arborescence des templates.
- [x] Séparation des layouts, des partials et des composants.
- [x] Création du layout principal partagé `layouts/base.html.twig`.
- [x] Mise en place de l'héritage des templates Twig.
- [x] Intégration des feuilles de style CSS.
- [x] Organisation des modules SCSS par responsabilité dans `app/assets/scss/`.
- [x] Harmonisation des classes `elpis-` et des propriétés CSS `--elpis-*`.
- [x] Intégration des ressources JavaScript.
- [x] Intégration des ressources graphiques.
- [x] Création du composant de bannière.
- [x] Création du composant de carte statistique.
- [x] Création du composant d'indicateur de rôle.
- [x] Création du composant de barre de progression.
- [x] Création du composant de présentation d'une équipe.
- [x] Création du composant de présentation d'une session.
- [x] Préparation de l'arborescence des templates des modules fonctionnels.
- [ ] Création du contenu du pied de page.
- [ ] Mise en place de l'affichage des messages flash.
- [ ] Création des pages d'erreur personnalisées.
- [x] Mise en place d'un mécanisme de publication des dépendances frontend.
- [x] Génération des ressources tierces dans `public/assets/vendor/` via `npm run build`.
- [x] Exclusion des ressources tierces générées dans `app/public/assets/vendor/` du versionnement.
- [ ] Validation de l'accessibilité des interfaces.

#### 4.2.1. Navigation et menu utilisateur

- [x] Partager la barre de navigation et le menu du compte via `_navbar.html.twig` et `_navbar_login.html.twig`.
- [x] Générer les liens Accueil et Participants à partir des routes Symfony et marquer la page active avec `aria-current="page"`.
- [x] Afficher une barre fixe en bas de l’écran sous 992 px avec Accueil, Menu et le compte. Donner accès à Participants dans le panneau mobile.
- [x] Simuler les états connecté et visiteur et conserver `?apercu=visiteur` entre les pages.
- [ ] Relier Équipes, Planning et Statistiques à leurs routes lorsque les pages seront disponibles.
- [x] Vérifier sous Chromium la navigation au clavier, les deux profils et le dernier contenu sur des fenêtres de taille mobile, tablette et ordinateur.
- [x] Fermer le panneau sur Échap, clic extérieur, ouverture du profil et passage au format ordinateur.

#### 4.2.2. Service de navigation

- [x] Centraliser les routes, les libellés, les icônes et les variantes mobiles dans `NavbarService`.
- [x] Exposer les entrées à Twig via `NavbarExtension` et `navbar_entries(app.current_route)`.
- [x] Lire `apercu` dans `_navbar.html.twig` pour simuler le profil visiteur indépendamment de l’authentification Discord prévue en section 4.5.
- [x] Adapter `scripts/codex_environment.py` pour rediriger Accueil dans la copie Twig et vérifier la génération en dossier temporaire.
- [x] Tester la sélection de la route active dans le service et les liens rendus sur `/` et `/participants` dans les deux modes.
- [x] Compiler le JavaScript du miroir séparément avec esbuild et vérifier la restauration des essais en cas d’échec dans une copie temporaire.
- [ ] Sur le miroir installé, vérifier les réponses HTTP et les liens dans les deux modes. Accueil doit rester actif sur `/codex` et Participants doit ouvrir `/participants` en conservant le mode visiteur.

### 4.3. Migration du tableau de bord

- [x] Migration du prototype PHP vers Symfony.
- [x] Transfert des données fictives dans le contrôleur.
- [x] Séparation des données et de leur présentation.
- [x] Création du template `dashboard/index.html.twig`.
- [x] Création de la page d’aperçu `/codex` avec des données fictives et une feuille CSS dédiées.
- [x] Création du miroir Twig, SCSS et JavaScript avec `scripts/build-codex.sh`, y compris le contrôleur et son test fonctionnel.
- [x] Exclusion des fichiers générés du versionnement et nettoyage du miroir avec `scripts/clean-codex.sh` et son mode `--dry-run`.
- [x] Validation du cycle création, nettoyage et reconstruction avec PHPUnit et contrôle HTTP de `/codex` (200, 404, 200) et de `/` (200).
- [x] Modularisation des indicateurs statistiques.
- [x] Modularisation du panneau de disponibilité par rôle.
- [x] Modularisation du panneau d'expérience des participants.
- [x] Modularisation du panneau de progression des équipes.
- [x] Modularisation du panneau des prochaines sessions.
- [x] Conservation de la gestion des participants polyvalents.
- [x] Conservation de l'identité graphique initiale.
- [x] Conservation de la disposition responsive Bootstrap.
- [x] Validation du rendu graphique après migration vers Twig.
- [ ] Validation systématique de la syntaxe des templates Twig.
- [ ] Externalisation des données fictives dans un service dédié.
- [ ] Suppression ou archivage sécurisé des anciens scripts de prototypage.

### 4.4. Persistance des données

- [ ] Installation et configuration de Doctrine ORM.
- [ ] Installation et configuration de Doctrine Migrations.
- [ ] Intégration de la configuration PostgreSQL existante.
- [ ] Intégration des secrets Docker dans la configuration Symfony.
- [ ] Validation de la connexion entre Doctrine et PostgreSQL.
- [ ] Validation des permissions de l'utilisateur PostgreSQL.
- [ ] Mise en place des entités.
- [ ] Mise en place des repositories.
- [ ] Mise en place des migrations de base de données.
- [ ] Mise en place des contraintes d'intégrité.
- [ ] Mise en place des données de démonstration (fixtures).
- [ ] Configuration d'une base de données dédiée aux tests.
- [ ] Validation de la persistance des données.

### 4.5. Sécurité et authentification

- [ ] Installation et configuration de Symfony Security.
- [ ] Définition du modèle utilisateur.
- [ ] Enregistrement de l'application auprès de Discord.
- [ ] Configuration des identifiants OAuth2.
- [ ] Sécurisation du secret client Discord.
- [ ] Mise en place de l'authentification Discord via OAuth2.
- [ ] Gestion des sessions utilisateur.
- [ ] Gestion de la déconnexion.
- [ ] Gestion des rôles et des autorisations.
- [ ] Protection des routes applicatives.
- [ ] Protection contre les attaques CSRF.
- [ ] Mise en place de la validation des données entrantes.
- [ ] Gestion des accès non autorisés.
- [ ] Journalisation des événements de sécurité.
- [ ] Validation des mécanismes de sécurité.

## Phase 5 — Développement fonctionnel

Périmètre prévisionnel à affiner après la validation du cahier des charges.

### 5.1. Gestion des utilisateurs et des personnages

- [ ] Gestion des profils utilisateur.
- [ ] Association des comptes Discord aux utilisateurs.
- [ ] Gestion des personnages FINAL FANTASY XIV.
- [ ] Association des personnages aux utilisateurs.
- [ ] Étude de faisabilité de l'intégration du Lodestone.
- [ ] Mise en place des interfaces de gestion des profils.

### 5.2. Gestion des participants

- [x] Création de la route `/participants` et du gabarit `participants/index.html.twig` avec la navigation commune.
- [ ] Affichage de la liste des participants dans le corps de la page.
- [ ] Gestion des inscriptions aux activités.
- [ ] Gestion des disponibilités individuelles.
- [ ] Gestion des rôles souhaités.
- [ ] Gestion des participants polyvalents.
- [ ] Gestion de l'expérience des participants.
- [ ] Gestion de la progression individuelle.
- [ ] Gestion des préférences de participation.
- [ ] Gestion des contraintes individuelles.
- [ ] Mise en place des interfaces de gestion des participants.

### 5.3. Gestion des donjons sans fond

- [ ] Création du référentiel des donjons sans fond.
- [ ] Gestion des conditions d'accès.
- [ ] Gestion des étages et des paliers.
- [ ] Gestion des objectifs de progression.
- [ ] Gestion des particularités propres à chaque donjon.

### 5.4. Gestion des équipes

- [ ] Création et modification des équipes.
- [ ] Gestion des membres des équipes.
- [ ] Gestion de l'attribution des rôles.
- [ ] Analyse de la compatibilité des disponibilités.
- [ ] Gestion des objectifs collectifs.
- [ ] Gestion des équipes en formation.
- [ ] Gestion des participants en attente d'une équipe.
- [ ] Gestion des remplaçants et des renforts.
- [ ] Suivi de la progression collective.
- [ ] Mise en place des interfaces de gestion des équipes.

### 5.5. Gestion du planning

- [ ] Création et modification des sessions.
- [ ] Gestion des sessions récurrentes.
- [ ] Gestion des disponibilités collectives.
- [ ] Gestion des confirmations de présence.
- [ ] Gestion des absences et des annulations.
- [ ] Détection des conflits de planification.
- [ ] Prise en compte des activités communautaires de la CL.
- [ ] Mise en place du calendrier des sessions.
- [ ] Mise en place des interfaces de gestion du planning.

### 5.6. Tableau de bord dynamique

- [ ] Création du service métier du tableau de bord.
- [ ] Remplacement des données fictives par les données PostgreSQL.
- [ ] Calcul des statistiques de participation.
- [ ] Calcul des statistiques de disponibilité par rôle.
- [ ] Calcul des statistiques de polyvalence.
- [ ] Calcul des statistiques d'expérience.
- [ ] Calcul des statistiques relatives aux équipes.
- [ ] Calcul des indicateurs de progression.
- [ ] Affichage dynamique des prochaines sessions.
- [ ] Gestion des états sans données.
- [ ] Gestion des informations nécessitant une intervention de l'organisation.

### 5.7. Administration

- [ ] Création de l'espace d'administration.
- [ ] Gestion des utilisateurs.
- [ ] Gestion des autorisations.
- [ ] Gestion des référentiels applicatifs.
- [ ] Gestion des paramètres de l'application.
- [ ] Consultation des journaux applicatifs.

## Phase 6 — Tests et validation

### 6.1. Qualité du code

- [x] Validation des conventions PSR-12.
- [x] Analyse statique du code avec PHPStan.
- [x] Mise en place des tests unitaires avec PHPUnit pour `NavbarService`.
- [ ] Mise en place des tests d'intégration.
- [x] Mise en place des tests fonctionnels.
- [ ] Automatisation des vérifications avec GitHub Actions.

### 6.2. Validation applicative

- [ ] Validation des règles métier.
- [ ] Validation des fonctionnalités.
- [ ] Validation de l'intégrité des données.
- [ ] Validation des mécanismes d'authentification.
- [ ] Validation des mécanismes d'autorisation.
- [ ] Validation des interfaces responsive.
- [ ] Validation de l'accessibilité.
- [ ] Analyse des performances applicatives.
- [ ] Analyse de la sécurité applicative.

### 6.3. Validation communautaire

- [ ] Mise à disposition d'une version de démonstration.
- [ ] Sélection d'un groupe de participants pilotes.
- [ ] Collecte des retours des utilisateurs.
- [ ] Identification des anomalies.
- [ ] Correction des anomalies.
- [ ] Validation fonctionnelle avant mise en production.

## Phase 7 — Mise en production

### 7.1. Infrastructure de production

- [ ] Choix de la solution d'hébergement.
- [ ] Choix et configuration du nom de domaine public.
- [ ] Configuration de l'environnement de production.
- [ ] Configuration du reverse proxy de production.
- [ ] Mise en place du chiffrement HTTPS.
- [ ] Sécurisation des accès à l'infrastructure.
- [ ] Configuration des secrets de production.
- [ ] Sécurisation de PostgreSQL.
- [ ] Désactivation des outils de développement en production.

### 7.2. Exploitation et maintenance

- [ ] Mise en place des sauvegardes PostgreSQL.
- [ ] Mise en place des sauvegardes de la configuration.
- [ ] Validation des procédures de restauration.
- [ ] Mise en place de la supervision.
- [ ] Mise en place de la rotation des journaux.
- [ ] Formalisation de la procédure de déploiement.
- [ ] Formalisation de la procédure de mise à jour.
- [ ] Formalisation de la procédure de retour arrière.

### 7.3. Publication

- [ ] Rédaction de la documentation utilisateur.
- [ ] Rédaction de la documentation d'administration.
- [ ] Publication d'une première version alpha.
- [ ] Publication d'une première version bêta.
- [ ] Validation de la version bêta.
- [ ] Publication de la première version stable — v1.0.0.
