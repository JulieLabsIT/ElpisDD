<?php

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
         return $this->render('codex/code.html.twig');
    }
}
