<?php

/*
 * ElpisDD — DashboardControllerTest.php
 * Vérifie la réponse HTTP, les indicateurs et les panneaux de la page d’accueil.
 * Révision du 2026-12-18 · Date de publication à définir.
 * Copyright © 2026 Julie Brindejont. Tous droits réservés.
 * Licence propriétaire. Voir LICENSE à la racine du dépôt.
 */

declare(strict_types=1);

namespace App\Tests\Functional\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class DashboardControllerTest extends WebTestCase
{
    public function testDashboardAccessible(): void
    {
        $client = static::createClient();

        $client->request('GET', '/');

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('.elpis-dashboard h2', 'Tableau de bord');
        self::assertSelectorCount(4, '.elpis-dashboard .elpis-stat');
        self::assertSelectorCount(4, '.elpis-dashboard .elpis-panel-title');
        self::assertSelectorTextContains('.elpis-dashboard', 'Prochaines sessions');
    }
}
