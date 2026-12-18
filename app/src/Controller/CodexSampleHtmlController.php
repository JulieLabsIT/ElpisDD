<?php

/*
 * ElpisDD — CodexSampleHtmlController.php
 * Traite les demandes de prévisualisation de l’interface sur /codex.
 * Révision du 2026-12-18 · Date de publication à définir.
 * Copyright © 2026 Julie Brindejont. Tous droits réservés.
 * Licence propriétaire. Voir LICENSE à la racine du dépôt.
 */

declare(strict_types=1);

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class CodexSampleHtmlController extends AbstractController
{
    #[Route('/codex', name: 'app_codex', methods: ['GET'])]
    public function codex(): Response
    {
         return $this->render('codex.html.twig');
    }
}
