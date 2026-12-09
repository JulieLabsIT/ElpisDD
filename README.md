# ElpisDD — Donjons Sans Fond

Application web communautaire destinée à l'organisation des activités liées aux donjons sans fond de FINAL FANTASY XIV, au sein de la compagnie libre « Les Gardiens d'Elpis ».

![Statut](https://img.shields.io/badge/Statut-En%20développement-orange)
![PHP](https://img.shields.io/badge/PHP-777BB4?logo=php&logoColor=white)
![PostgreSQL](https://img.shields.io/badge/PostgreSQL-4169E1?logo=postgresql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-7952B3?logo=bootstrap&logoColor=white)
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
| PostgreSQL | Persistance des données | En place |
| Symfony | Framework applicatif | Prévu |
| Doctrine ORM | Couche d'accès aux données | Prévu |
| Twig | Moteur de templates | Prévu |

### Frontend

- HTML5
- CSS3
- JavaScript
- Bootstrap
- Interface responsive

### Intégrations externes envisagées

- Discord — Authentification et identification des utilisateurs via OAuth2.
- Lodestone — Consultation et vérification des informations relatives aux personnages.

### Outils de développement

- Visual Studio Code
- Git
- Composer
- Xdebug

## 4. Architecture applicative

L'application s'appuie sur une architecture web monolithique modulaire, permettant de séparer progressivement les différentes responsabilités :

- Routage et traitement des requêtes HTTP.
- Présentation et rendu des interfaces.
- Logique métier.
- Authentification et gestion des autorisations.
- Accès et persistance des données.
- Intégration des services externes.

Cette architecture a pour objectif de faciliter la maintenance, l'évolution et la réutilisation des composants applicatifs.

## 5. État du projet

Le projet est actuellement en phase de développement initial.

L'infrastructure technique et le premier prototype graphique ont été mis en place. Les prochaines étapes concernent la structuration du backend et l'intégration progressive des fonctionnalités métier.

À ce stade, le tableau de bord utilise principalement des données fictives destinées à la validation de l'interface.

## 6. Déploiement

L'environnement de développement repose actuellement sur la machine virtuelle DockerHost de l'infrastructure LabSpace.

Le déploiement est réalisé à l'aide de Docker Compose.

La procédure complète d'installation, de configuration et de déploiement sera documentée au fur et à mesure de l'avancement du projet.

## 7. Roadmap

Les différentes étapes de développement et les objectifs techniques sont disponibles dans le fichier [ROADMAP.md](ROADMAP.md).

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