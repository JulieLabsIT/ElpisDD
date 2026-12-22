<!--
    ElpisDD — CHANGELOG.md
    Recense les évolutions du projet par version.
    Révision du 2026-12-22 · Date de publication à définir.
    Copyright © 2026 Julie Brindejont. Tous droits réservés.
    Licence propriétaire. Voir LICENSE à la racine du dépôt.
-->

# Journal des modifications — ElpisDD

Ce journal regroupe les évolutions du projet par version. Les travaux à venir figurent dans la [feuille de route](Roadmap.md).

## Non publié

### 22 décembre 2026 — Menu mobile et JavaScript

- Sous 992 px, la barre affiche Accueil, Menu et le compte. Le panneau Menu donne accès à Participants dans les deux profils. Le service identifie les entrées principales indépendamment de la route du miroir.
- Le panneau se ferme au clic extérieur, à l’ouverture du profil et au passage au format ordinateur. Échap rend le focus au bouton Menu.
- esbuild assemble les modules JavaScript. Le générateur prépare un script distinct pour `/codex` et prend en charge sa restauration et son nettoyage.
- Les tests vérifient les liens et la page active dans la barre et le panneau mobile.

### 21 décembre 2026 — Navigation et page Participants

- `NavbarService` centralise les entrées du menu et la sélection de la page active. Le fragment Twig appelle `navbar_entries()` et gère le mode visiteur pour les deux pages.
- Le générateur du miroir adapte désormais l’entrée Accueil dans la copie Twig. Il ne dépend plus de la présence du menu dans le contrôleur.
- Les nouveaux tests unitaires et fonctionnels couvrent la sélection de la route active, les liens désactivés et les deux profils de démonstration sur `/` et `/participants`.
- La barre et le menu du compte partagent le seuil mobile via la mixin SCSS `nav-mobile`. Sur mobile, l’icône Discord reprend le violet clair de la palette.
- Le tableau de bord et la nouvelle page `/participants` partagent une barre de navigation qui indique la page active. Sous 992 px, la barre se fixe en bas de l’écran et masque le lien Participants. La liste des participants reste à créer.
- Le menu du compte permet de simuler la connexion et la déconnexion. Les liens de navigation conservent le mode visiteur entre les pages.
- Le générateur Codex redirige l’accueil et les actions du compte vers `/codex`. Le test généré contrôle le lien actif et accepte les URL des feuilles de style avec un paramètre de version.

### 19 décembre 2026 — Gestion du miroir Codex (`2e6f00a`)

- `scripts/build-codex.sh` génère un miroir local des vues et des styles du dashboard, avec son propre contrôleur et son test fonctionnel. La reconstruction avec `--force` remplace les essais existants.
- `scripts/clean-codex.sh --dry-run` liste les cibles du nettoyage. Sans cette option, le script retire le miroir et la route `/codex`.
- Les fichiers générés sont désormais exclus du versionnement. Après un clonage, lancer le script de création pour accéder à l’aperçu.

### 19 décembre 2026 — Prévisualisation du tableau de bord (`aceb2c9`)

- La page `/codex` reprend le gabarit du tableau de bord avec ses propres données fictives et une feuille CSS dédiée.
- Ajout des commandes npm `build:sample`, `build:scss:sample` et `watch:scss:sample`. Le script `update-css.sh` accepte désormais `--sample` seul ou avec `--watch`.

### 18 décembre 2026 — Identité visuelle et documentation (`79dae63`, `e75c97d`)

- Nouvelle bannière avec emblème, titre en dégradé doré et mise en page adaptée aux petits écrans.
- Ajout de `scripts/update-css.sh` pour compiler et surveiller les styles de l’application.
- Documentation des modules SCSS et ajout d’en-têtes de licence et de révision aux sources.

### 17 décembre 2026 — Refonte du tableau de bord (`7ff80f6`)

- Réorganisation des indicateurs et des panneaux de disponibilité, d'expérience, de sessions et de progression des équipes.
- Nouvelle bannière, navigation remaniée et maquette du menu utilisateur. Le tableau de bord utilise encore des données de démonstration.
- Découpage des styles en modules SCSS et adoption du préfixe `elpis-`. Ajout de commandes npm pour compiler, surveiller et compresser les styles.
- Ajout de la page d'aperçu `/codex` et de son test fonctionnel. Le test du tableau de bord vérifie désormais aussi son contenu.
- Montage de la configuration Nginx via Docker Compose et restriction de l'accès direct à `index.php`.

### 10 décembre 2026 — Environnement de développement (`dc0a89f`)

- Ajout des scripts de préparation et de nettoyage ainsi que du service Node.js pour la publication des ressources.
- Alignement des permissions des conteneurs sur celles de l'hôte et simplification des montages Docker.
- Intégration de PHP_CodeSniffer, PHPStan niveau 8 et PHPUnit dans la commande `composer quality`.

### 10 décembre 2026 — Intégration de Symfony et Twig (`a455fd8`)

- Installation de Symfony 7.4 LTS et organisation de l'application dans `app/`.
- Migration du tableau de bord vers un contrôleur Symfony et des composants Twig réutilisables.

### 9 décembre 2026 — Création du projet (`ab8dfe4`)

- Mise en place de l'infrastructure Docker avec PHP et Nginx.
- Création du premier prototype graphique du tableau de bord.
