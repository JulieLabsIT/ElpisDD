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

## Phase 2 — Environnement de développement

- [x] Configuration de VS Code avec Remote SSH.
- [x] Mise en place de Dev Containers.
- [x] Création de la configuration Docker spécifique au développement.
- [x] Installation et configuration de Xdebug côté PHP.
- [ ] Validation du débogage avec les points d'arrêt.
- [ ] Installation et configuration d'Intelephense.
- [ ] Configuration des permissions utilisateur du Dev Container.
- [ ] Installation et configuration de Composer.
- [ ] Configuration de l'autoloading PSR-4.
- [ ] Mise en place des conventions de développement PSR-12.
- [ ] Installation et configuration de PHPStan.
- [ ] Installation et configuration de PHPUnit.
- [ ] Initialisation du dépôt Git.
- [ ] Configuration du fichier `.gitignore`.

## Phase 3 — Conception applicative

- [ ] Finalisation du cahier des charges.
- [ ] Identification des fonctionnalités.
- [ ] Définition des rôles et des permissions.
- [ ] Conception du modèle conceptuel de données (MCD).
- [ ] Conception du modèle logique de données (MLD).
- [ ] Conception de l'architecture logicielle.
- [ ] Définition de l'arborescence applicative.
- [ ] Conception des interfaces utilisateur.
- [ ] Définition des règles de sécurité applicative.

## Phase 4 — Développement du socle applicatif

- [ ] Mise en place du système de configuration.
- [ ] Création du gestionnaire de connexion PostgreSQL.
- [ ] Mise en place des migrations de base de données.
- [ ] Mise en place du système de routage.
- [ ] Mise en place de la gestion des erreurs et des exceptions.
- [ ] Mise en place du système de journalisation.
- [ ] Intégration de Bootstrap.
- [ ] Mise en place de l'authentification Discord via OAuth2.
- [ ] Gestion des sessions utilisateur.

## Phase 5 — Développement fonctionnel

À détailler après la validation du cahier des charges.

## Phase 6 — Tests et validation

À détailler.

## Phase 7 — Mise en production

À détailler.