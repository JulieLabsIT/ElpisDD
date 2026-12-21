<?php

/*
 * ElpisDD — NavbarExtension.php
 * Expose les entrées de navigation aux vues Twig.
 * Révision du 2026-12-21 · Date de publication à définir.
 * Copyright © 2026 Julie Brindejont. Tous droits réservés.
 * Licence propriétaire. Voir LICENSE à la racine du dépôt.
 */

declare(strict_types=1);

namespace App\Twig;

use App\Services\NavbarService;
use Override;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

final class NavbarExtension extends AbstractExtension
{
    public function __construct(
        private readonly NavbarService $navbarService,
    ) {
    }

    #[Override]
    public function getFunctions(): array
    {
        return [
            new TwigFunction(
                'navbar_entries',
                [$this->navbarService, 'getEntries']
            )
        ];
    }
}
