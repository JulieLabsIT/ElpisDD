<?php

/*
 * ElpisDD — CodexSampleHtmlControllerTest.php
 * Vérifie la réponse HTTP de la page de prévisualisation.
 * Révision du 2026-12-18 · Date de publication à définir.
 * Copyright © 2026 Julie Brindejont. Tous droits réservés.
 * Licence propriétaire. Voir LICENSE à la racine du dépôt.
 */

declare(strict_types=1);

namespace App\Tests\Functional\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class CodexSampleHtmlControllerTest extends WebTestCase
{
    public function testCodexSampleHtmlAccessible(): void
    {
        $client = static::createClient();

        $client->request('GET', '/codex');

        self::assertResponseIsSuccessful();
    }
}
