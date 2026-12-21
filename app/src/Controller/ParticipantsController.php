<?php

/*
 * ElpisDD — ParticipantsController.php
 * Affiche la page Participants avec la navigation et le profil de démonstration.
 * Révision du 2026-12-21 · Date de publication à définir.
 * Copyright © 2026 Julie Brindejont. Tous droits réservés.
 * Licence propriétaire. Voir LICENSE à la racine du dépôt.
 */

declare(strict_types=1);

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ParticipantsController extends AbstractController
{
    #[Route('/participants', name: 'app_participants', methods: ['GET'])]
    public function participants(): Response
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
        return $this->render('participants/index.html.twig', [
            'navbar' => $navbar,
            'visiteur' => $visiteur,
        ]);
    }
}
