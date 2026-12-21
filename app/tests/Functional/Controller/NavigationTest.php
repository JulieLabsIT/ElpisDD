<?php

/*
 * ElpisDD — NavigationTest.php
 * Vérifie la navigation des deux profils sur les pages accessibles.
 * Révision du 2026-12-21 · Date de publication à définir.
 * Copyright © 2026 Julie Brindejont. Tous droits réservés.
 * Licence propriétaire. Voir LICENSE à la racine du dépôt.
 */

declare(strict_types=1);

namespace App\Tests\Functional\Controller;

use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class NavigationTest extends WebTestCase
{
    /** @return iterable<string, array{string, bool}> */
    public static function pages(): iterable
    {
        foreach (['/', '/participants'] as $path) {
            yield $path . ' connecté' => [$path, false];
            yield $path . ' visiteur' => [$path, true];
        }
    }

    #[DataProvider('pages')]
    public function testNavigation(string $path, bool $visitor): void
    {
        $client = static::createClient();
        $query = $visitor ? '?apercu=visiteur' : '';
        $client->request('GET', $path . $query);

        self::assertResponseIsSuccessful();
        self::assertSelectorCount(1, 'nav a[aria-current="page"]');
        self::assertSelectorExists('nav a[aria-current="page"][href="' . $path . $query . '"]');
        self::assertSelectorTextContains('.navbar-nav a[href="/' . $query . '"]', 'Accueil');
        self::assertSelectorTextContains('.navbar-nav a[href="/participants' . $query . '"]', 'Participants');
        self::assertSelectorCount(3, '.navbar-nav a[aria-disabled="true"]:not([href])');

        if ($visitor) {
            self::assertSelectorTextContains('.elpis-nav-account a[href="/"]', 'Connexion Discord');
        } else {
            self::assertSelectorTextContains('.elpis-nav-account a[href="/?apercu=visiteur"]', 'Déconnexion');
        }
    }
}
