# Journal des modifications — ElpisDD

Ce journal regroupe les évolutions du projet par version. Les travaux à venir figurent dans la [feuille de route](Roadmap.md).

## Non publié

### 17 décembre 2026 — Refonte du tableau de bord (`54bc2e1`)

- Réorganisation des indicateurs et des panneaux de disponibilité, d'expérience, de sessions et de progression des équipes.
- Nouvelle bannière, navigation remaniée et maquette du menu utilisateur. Le tableau de bord utilise encore des données de démonstration.
- Découpage des styles en modules SCSS et adoption du préfixe `elpis-`. Ajout de commandes npm pour compiler, surveiller et compresser les styles.
- Ajout de la page d'aperçu `/codex` et de son test fonctionnel. Le test du tableau de bord vérifie désormais aussi son contenu.
- Montage de la configuration Nginx via Docker Compose et restriction de l'accès direct à `index.php`.

### 10 décembre 2026 — Environnement de développement (`fdb48b1`)

- Ajout des scripts de préparation et de nettoyage ainsi que du service Node.js pour la publication des ressources.
- Alignement des permissions des conteneurs sur celles de l'hôte et simplification des montages Docker.
- Intégration de PHP_CodeSniffer, PHPStan niveau 8 et PHPUnit dans la commande `composer quality`.

### 10 décembre 2026 — Intégration de Symfony et Twig (`a455fd8`)

- Installation de Symfony 7.4 LTS et organisation de l'application dans `app/`.
- Migration du tableau de bord vers un contrôleur Symfony et des composants Twig réutilisables.

### 9 décembre 2026 — Création du projet (`ab8dfe4`)

- Mise en place de l'infrastructure Docker avec PHP et Nginx.
- Création du premier prototype graphique du tableau de bord.
