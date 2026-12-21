<?php

/*
 * ElpisDD — DashboardController.php
 * Fournit les données de démonstration et affiche le tableau de bord.
 * Révision du 2026-12-21 · Date de publication à définir.
 * Copyright © 2026 Julie Brindejont. Tous droits réservés.
 * Licence propriétaire. Voir LICENSE à la racine du dépôt.
 */

declare(strict_types=1);

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class DashboardController extends AbstractController
{
    #[Route('/', name: 'app_dashboard', methods: ['GET'])]
    public function index(): Response
    {
        //Test connexion utilisateur (démo ici)
        $visiteur = (isset($_GET['apercu']) && $_GET['apercu'] === 'visiteur') ? true : false;

        // Données utilisé pour la navigation.
        $navbar = [
            [
                'libelle'       => 'Accueil',
                'icone'         => 'house-door',
                'route'         => 'app_dashboard'
            ],
            [
                'libelle'       => 'Participants',
                'icone'         => 'people',
                'ordinateur'    => true,
                'route'         => 'app_participants'
            ],
            [
                'libelle'       => 'Équipes',
                'icone'         => 'diagram-3',
                'iconeMobile'   => 'people',
            ],
            [
                'libelle'       => 'Planning',
                'icone'         => 'calendar3',
                'iconeMobile'   => 'calendar',
                'mobile'        => 'Sessions',
            ],
            [
                'libelle'       => 'Statistiques',
                'icone'         => 'bar-chart-fill',
                'mobile'        => 'Progression',
            ]
        ];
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

        $totalExperiences = array_sum(
            array_column($experiences, 'nombre')
        );

        return $this->render('dashboard/index.html.twig', [
            'statistiques' => $statistiques,
            'totalParticipants' => $totalParticipants,
            'totalPolyvalents' => $totalPolyvalents,
            'roles' => $roles,
            'experiences' => $experiences,
            'totalExperiences' => $totalExperiences,
            'equipes' => $equipes,
            'sessions' => $sessions,
            'navbar' => $navbar,
            'visiteur' => $visiteur,
        ]);
    }
}
