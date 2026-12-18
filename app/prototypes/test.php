<?php

/*
 * ElpisDD — test.php
 * Présente le prototype PHP du tableau de bord avec des données fictives.
 * Révision du 2026-12-18 · Date de publication à définir.
 * Copyright © 2026 Julie Brindejont. Tous droits réservés.
 * Licence propriétaire. Voir LICENSE à la racine du dépôt.
 */

// Données fictives pour la conception du tableau de bord.

$statistiques = [
    [
        'titre' => 'Participants inscrits',
        'valeur' => 24,
        'description' => '18 participants actifs'
    ],
    [
        'titre' => 'Équipes constituées',
        'valeur' => 5,
        'description' => '4 complètes, 1 en formation'
    ],
    [
        'titre' => 'Sessions planifiées',
        'valeur' => 8,
        'description' => '3 cette semaine'
    ],
    [
        'titre' => 'Joueurs disponibles',
        'valeur' => 6,
        'description' => 'En attente d’une équipe'
    ]
];

$totalParticipants = 24;
$totalPolyvalents = 10;

$roles = [
    [
        'nom' => 'Tank',
        'nombre' => 14,
        'couleur' => '#648ad8'
    ],
    [
        'nom' => 'Soigneur',
        'nombre' => 17,
        'couleur' => '#65b68a'
    ],
    [
        'nom' => 'DPS',
        'nombre' => 21,
        'couleur' => '#c45d76'
    ]
];

$experiences = [
    ['nom' => 'Débutants', 'nombre' => 10],
    ['nom' => 'En progression', 'nombre' => 8],
    ['nom' => 'Expérimentés', 'nombre' => 6]
];

$equipes = [
    [
        'nom' => 'Les Veilleurs d’Elpis',
        'donjon' => 'Palais des morts',
        'etage' => 140,
        'maximum' => 200
    ],
    [
        'nom' => 'Les Éclats d’Azem',
        'donjon' => 'Palais des morts',
        'etage' => 80,
        'maximum' => 200
    ],
    [
        'nom' => 'Les Explorateurs de l’Éther',
        'donjon' => 'Pilier des Cieux',
        'etage' => 40,
        'maximum' => 100
    ]
];

$sessions = [
    [
        'date' => '11 déc.',
        'heure' => '21h00',
        'titre' => 'Les Veilleurs d’Elpis',
        'description' => 'Palais des morts — Étage 141',
        'confirmee' => true
    ],
    [
        'date' => '12 déc.',
        'heure' => '20h30',
        'titre' => 'Les Éclats d’Azem',
        'description' => 'Palais des morts — Étage 81',
        'confirmee' => true
    ],
    [
        'date' => '13 déc.',
        'heure' => '14h00',
        'titre' => 'Initiation au Palais des morts',
        'description' => 'Départ étage 1',
        'confirmee' => false
    ]
];

$totalExperiences = array_sum(array_column($experiences, 'nombre'));

?>

<!DOCTYPE html>
<html lang="fr" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>ElpisDD</title>

    <link rel="stylesheet"
          href="/assets/vendor/bootstrap/css/bootstrap.min.css">

    <link rel="stylesheet"
          href="/assets/css/elpisdd.css">
</head>
<body>

    <main class="container py-4">
        <header class="elpisdd-hero mb-4">
            <div class="elpisdd-hero-overlay">
                <h1 class="mb-0">
                    <img
                        src="/assets/images/logo-elpisdd.png"
                        alt="Les Gardiens d'Elpis — Donjons Sans Fond"
                        class="elpisdd-hero-logo img-fluid"
                    >
                </h1>
            </div>
        </header>

        <div class="row g-3">
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card p-3">Participants</div>
            </div>

            <div class="col-12 col-md-6 col-lg-4">
                <div class="card p-3">Équipes</div>
            </div>

            <div class="col-12 col-md-6 col-lg-4">
                <div class="card p-3">Sessions</div>
            </div>
        </div>

        <section class="elpisdd-dashboard mt-4">

            <header class="mb-4">
                <h2 class="elpisdd-title">Tableau de bord</h2>

                <p class="elpisdd-muted mb-0">
                    Retrouvez les dernières informations concernant
                    les donjons sans fond de la compagnie libre.
                </p>

                <small class="elpisdd-muted">
                    Données de démonstration
                </small>
            </header>

            <!-- Indicateurs principaux -->

            <div class="row g-3 mb-4">

                <?php foreach ($statistiques as $statistique): ?>

                    <div class="col-6 col-lg-3">

                        <article class="elpisdd-panel h-100">

                            <div class="elpisdd-stat-label">
                                <?= htmlspecialchars($statistique['titre']) ?>
                            </div>

                            <div class="elpisdd-stat-value">
                                <?= $statistique['valeur'] ?>
                            </div>

                            <small class="elpisdd-muted">
                                <?= htmlspecialchars($statistique['description']) ?>
                            </small>

                        </article>

                    </div>

                <?php endforeach; ?>

            </div>

            <!-- Statistiques communautaires -->

            <div class="row g-3 mb-4">

                <!-- Répartition des rôles -->

                <!-- Disponibilité par rôle -->

            <div class="col-12 col-lg-6">

                <article class="elpisdd-panel h-100">

                    <h3 class="elpisdd-panel-title mb-2">
                        Disponibilité par rôle
                    </h3>

                    <p class="elpisdd-muted small mb-4">
                        <?= $totalParticipants ?> participants inscrits
                    </p>

                    <?php foreach ($roles as $role): ?>

                        <?php
                        $pourcentage = $totalParticipants > 0
                            ? round($role['nombre'] / $totalParticipants * 100)
                            : 0;
                        ?>

                        <div class="mb-3">

                            <div class="d-flex align-items-center mb-2">

                                <span
                                    class="elpisdd-role-indicator me-2"
                                    style="background-color: <?= $role['couleur'] ?>">
                                </span>

                                <span>
                                    <?= htmlspecialchars($role['nom']) ?>
                                </span>

                                <strong class="ms-auto">
                                    <?= $role['nombre'] ?> / <?= $totalParticipants ?>
                                </strong>

                                <span class="elpisdd-muted ms-3">
                                    <?= $pourcentage ?> %
                                </span>

                            </div>

                            <div
                                class="progress elpisdd-progress"
                                role="progressbar"
                                aria-label="<?= htmlspecialchars($role['nom']) ?>"
                                aria-valuenow="<?= $pourcentage ?>"
                                aria-valuemin="0"
                                aria-valuemax="100">

                                <div
                                    class="progress-bar"
                                    style="<?= sprintf(
                                        'width: %d%%; background-color: %s;',
                                        $pourcentage,
                                        $role['couleur']
                                    ) ?>">
                                </div>

                            </div>

                        </div>

                    <?php endforeach; ?>

                    <div class="elpisdd-role-summary mt-4">

                        <div class="d-flex align-items-center">

                            <div>
                                <strong>Participants polyvalents</strong>

                                <div class="elpisdd-muted small">
                                    Disponibles pour les trois rôles
                                </div>
                            </div>

                            <strong class="elpisdd-gold fs-3 ms-auto">
                                <?= $totalPolyvalents ?>
                            </strong>

                        </div>

                    </div>

                    <p class="elpisdd-muted small mt-3 mb-0">
                        Un participant peut être comptabilisé
                        dans plusieurs rôles.
                    </p>

                </article>

            </div>

                <!-- Expérience des participants -->

                <div class="col-12 col-lg-6">

                    <article class="elpisdd-panel h-100">

                        <h3 class="elpisdd-panel-title">
                            Expérience des participants
                        </h3>

                        <?php foreach ($experiences as $experience): ?>

                            <?php
                            $pourcentage = $totalExperiences > 0
                                ? round($experience['nombre'] / $totalExperiences * 100)
                                : 0;
                            ?>

                            <div class="mb-3">

                                <div class="d-flex justify-content-between mb-2">

                                    <span>
                                        <?= htmlspecialchars($experience['nom']) ?>
                                    </span>

                                    <span>
                                        <?= $experience['nombre'] ?>
                                        (<?= $pourcentage ?> %)
                                    </span>

                                </div>

                                <div
                                    class="progress elpisdd-progress"
                                    role="progressbar"
                                    aria-label="<?= htmlspecialchars($experience['nom']) ?>"
                                    aria-valuenow="<?= $pourcentage ?>"
                                    aria-valuemin="0"
                                    aria-valuemax="100">

                                    <div
                                        class="progress-bar"
                                        style="width: <?= $pourcentage ?>%">
                                    </div>

                                </div>

                            </div>

                        <?php endforeach; ?>

                    </article>

                </div>

            </div>

            <!-- Organisation des équipes -->

            <div class="row g-3 mb-4">

                <!-- Progression -->

                <div class="col-12 col-lg-6">

                    <article class="elpisdd-panel h-100">

                        <h3 class="elpisdd-panel-title">
                            Progression des équipes
                        </h3>

                        <?php foreach ($equipes as $equipe): ?>

                            <?php
                            $progression = $equipe['maximum'] > 0
                                ? round($equipe['etage'] / $equipe['maximum'] * 100)
                                : 0;
                            ?>

                            <div class="elpisdd-team mb-3">

                                <div class="d-flex justify-content-between gap-2">

                                    <strong>
                                        <?= htmlspecialchars($equipe['nom']) ?>
                                    </strong>

                                    <span class="elpisdd-gold text-nowrap">
                                        <?= $equipe['etage'] ?>
                                        /
                                        <?= $equipe['maximum'] ?>
                                    </span>

                                </div>

                                <small class="elpisdd-muted">
                                    <?= htmlspecialchars($equipe['donjon']) ?>
                                </small>

                                <div
                                    class="progress elpisdd-progress elpisdd-progress-gold mt-2"
                                    role="progressbar"
                                    aria-label="<?= htmlspecialchars($equipe['nom']) ?>"
                                    aria-valuenow="<?= $progression ?>"
                                    aria-valuemin="0"
                                    aria-valuemax="100">

                                    <div
                                        class="progress-bar"
                                        style="width: <?= $progression ?>%">
                                    </div>

                                </div>

                            </div>

                        <?php endforeach; ?>

                    </article>

                </div>

                <!-- Prochaines sessions -->

                <div class="col-12 col-lg-6">

                    <article class="elpisdd-panel h-100">

                        <h3 class="elpisdd-panel-title">
                            Prochaines sessions
                        </h3>

                        <?php foreach ($sessions as $session): ?>

                            <div class="elpisdd-session">

                                <div class="elpisdd-session-date">

                                    <strong><?= $session['date'] ?></strong>
                                    <small><?= $session['heure'] ?></small>

                                </div>

                                <div class="flex-grow-1">

                                    <strong>
                                        <?= htmlspecialchars($session['titre']) ?>
                                    </strong>

                                    <div class="elpisdd-muted small">
                                        <?= htmlspecialchars($session['description']) ?>
                                    </div>

                                    <small class="<?= $session['confirmee']
                                        ? 'elpisdd-confirmed'
                                        : 'elpisdd-gold' ?>">

                                        <?= $session['confirmee']
                                            ? 'Confirmée'
                                            : 'Recrutement en cours' ?>

                                    </small>

                                </div>

                            </div>

                        <?php endforeach; ?>

                    </article>

                </div>

            </div>

        </section>
    </main>

    <script src="/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="/assets/js/elpisdd.js"></script>
</body>
</html>