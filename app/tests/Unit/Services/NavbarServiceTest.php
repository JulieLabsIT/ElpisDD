<?php

/*
 * ElpisDD — NavbarServiceTest.php
 * Vérifie la sélection de la page active selon la route.
 * Révision du 2026-12-21 · Date de publication à définir.
 * Copyright © 2026 Julie Brindejont. Tous droits réservés.
 * Licence propriétaire. Voir LICENSE à la racine du dépôt.
 */

declare(strict_types=1);

namespace App\Tests\Unit\Services;

use App\Services\NavbarService;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class NavbarServiceTest extends TestCase
{
    /** @return iterable<string, array{?string, list<string>}> */
    public static function routes(): iterable
    {
        yield 'accueil' => ['app_dashboard', ['app_dashboard']];
        yield 'participants' => ['app_participants', ['app_participants']];
        yield 'préfixe commun' => ['app_participantsarchive', []];
        yield 'route absente' => [null, []];
    }

    /** @param list<string> $expected */
    #[DataProvider('routes')]
    public function testActiveRoutes(?string $route, array $expected): void
    {
        $entries = (new NavbarService())->getEntries($route);
        $active = array_filter($entries, static fn (array $entry): bool => $entry['active'] ?? false);

        self::assertSame($expected, array_column($active, 'route'));
    }
}
