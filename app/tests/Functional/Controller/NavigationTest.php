<?php

/*
 * ElpisDD — NavigationTest.php
 * Vérifie la navigation des deux profils sur les pages accessibles.
 * Révision du 2026-12-22 · Date de publication à définir.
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
        self::assertSelectorExists('script[src$="/elpisdd.js"], script[src*="/elpisdd.js?"]');
        self::assertSelectorNotExists('script[src*="/elpisdd-sample.js"]');
        self::assertSelectorExists('button[aria-controls="elpis-mobile-menu"][aria-expanded="false"]');
        self::assertSelectorExists('#elpis-mobile-menu.collapse.d-lg-none');
        self::assertSelectorExists('.navbar-nav li:not(.d-none) a[href="/' . $query . '"]');
        self::assertSelectorExists('.navbar-nav li.d-none.d-lg-block a[href="/participants' . $query . '"]');
        self::assertSelectorNotExists('#elpis-mobile-menu a[href="/' . $query . '"]');

        // Accueil reste dans la barre. Participants a une copie dans le panneau mobile.
        foreach (['.navbar-nav', '#elpis-mobile-menu'] as $container) {
            $active = $container . ' a[aria-current="page"]';
            if ($container === '#elpis-mobile-menu' && $path === '/') {
                self::assertSelectorNotExists($active);
            } else {
                self::assertSelectorCount(1, $active);
                self::assertSelectorExists($active . '[href="' . $path . $query . '"]');
            }
            self::assertSelectorTextContains($container . ' a[href="/participants' . $query . '"]', 'Participants');
            self::assertSelectorCount(3, $container . ' a[aria-disabled="true"]:not([href])');
        }

        if ($visitor) {
            self::assertSelectorTextContains('.elpis-nav-account a[href="/"]', 'Connexion Discord');
        } else {
            self::assertSelectorTextContains('.elpis-nav-account a[href="/?apercu=visiteur"]', 'Déconnexion');
        }
    }
}
