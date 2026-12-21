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
        return $this->render('participants/index.html.twig');
    }
}
