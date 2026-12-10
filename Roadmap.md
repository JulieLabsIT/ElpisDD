# Roadmap — ElpisDD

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

## Phase 2 — Environnement de développement

### 2.1. Configuration de l'environnement

- [x] Configuration de VS Code avec Remote SSH.
- [x] Mise en place de Dev Containers.
- [x] Création de la configuration Docker spécifique au développement.
- [x] Installation et configuration de Xdebug côté PHP.
- [x] Identification et contournement du dysfonctionnement de la journalisation Xdebug.
- [x] Adaptation du Dev Container à la nouvelle arborescence.
- [ ] Validation du débogage avec les points d'arrêt.
- [ ] Installation et configuration d'Intelephense.
- [ ] Configuration des permissions utilisateur du Dev Container.
- [x] Installation et configuration de Composer.
- [x] Configuration de l'autoloading PSR-4.
- [ ] Mise en place des conventions de développement PSR-12.
- [ ] Installation et configuration de PHPStan.
- [ ] Installation et configuration de PHPUnit.

### 2.2. Versionnement et documentation

- [x] Définition du nom de l'application — ElpisDD.
- [x] Définition du régime de licence — Propriétaire, tous droits réservés.
- [x] Configuration de la licence dans Composer.
- [x] Rédaction du fichier `LICENSE`.
- [x] Rédaction du fichier `README.md`.
- [x] Rédaction du fichier `Roadmap.md`.
- [ ] Initialisation du dépôt Git local.
- [ ] Configuration du fichier `.gitignore`.
- [ ] Création du premier commit.
- [x] Choix de GitHub comme plateforme de versionnement distant.
- [x] Choix d'un dépôt public permettant la consultation des sources.
- [ ] Validation de la configuration du dépôt GitHub.
- [ ] Vérification de l'exclusion des fichiers et données sensibles.
- [ ] Définition d'une stratégie de gestion des branches.
- [ ] Mise en place des conventions Conventional Commits.
- [ ] Publication de l'intégration Symfony et Twig sur GitHub.
- [ ] Mise en place du versionnement sémantique (SemVer).
- [ ] Mise en place du fichier `CHANGELOG.md`.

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
- [x] Configuration du Front Controller `public/index.php`.
- [x] Mise en place du système de routage par attributs PHP.
- [x] Création du premier contrôleur — `DashboardController`.
- [x] Validation du routage Symfony.
- [x] Validation du fonctionnement de Symfony via HTTP.
- [x] Validation de l'accès à l'application via Traefik.
- [ ] Validation complète de la configuration de sécurité Nginx.
- [ ] Configuration de l'environnement de test.
- [ ] Configuration de l'environnement de production.
- [ ] Validation des permissions d'écriture du cache Symfony.
- [ ] Validation de l'injection de dépendances.
- [ ] Personnalisation de la gestion des erreurs et des exceptions.
- [ ] Mise en place du système de journalisation applicative.
- [ ] Validation du débogage Xdebug avec Symfony.

### 4.2. Intégration de Twig et du frontend

- [x] Installation et configuration de Twig.
- [x] Installation du composant Symfony Asset.
- [x] Intégration de Bootstrap.
- [x] Définition de l'arborescence des templates.
- [x] Séparation des layouts, des partials et des composants.
- [x] Création du layout principal `base.html.twig`.
- [x] Mise en place de l'héritage des templates Twig.
- [x] Intégration des feuilles de style CSS.
- [x] Intégration des ressources JavaScript.
- [x] Intégration des ressources graphiques.
- [x] Création du composant de bannière.
- [x] Création du composant de navigation provisoire.
- [x] Création du composant de carte statistique.
- [x] Création du composant d'indicateur de rôle.
- [x] Création du composant de barre de progression.
- [x] Création du composant de présentation d'une équipe.
- [x] Création du composant de présentation d'une session.
- [x] Préparation de l'arborescence des templates des modules fonctionnels.
- [ ] Création du contenu du pied de page.
- [ ] Mise en place de l'affichage des messages flash.
- [ ] Mise en place de la navigation dynamique.
- [ ] Création des pages d'erreur personnalisées.
- [ ] Mise en place d'un mécanisme de publication des dépendances frontend.
- [ ] Validation de l'accessibilité des interfaces.

### 4.3. Migration du tableau de bord

- [x] Migration du prototype PHP vers Symfony.
- [x] Transfert des données fictives dans le contrôleur.
- [x] Séparation des données et de leur présentation.
- [x] Création du template `dashboard/index.html.twig`.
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

- [ ] Validation des conventions PSR-12.
- [ ] Analyse statique du code avec PHPStan.
- [ ] Mise en place des tests unitaires avec PHPUnit.
- [ ] Mise en place des tests d'intégration.
- [ ] Mise en place des tests fonctionnels.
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