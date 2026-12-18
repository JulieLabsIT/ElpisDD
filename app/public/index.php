<?php

/*
 * ElpisDD — index.php
 * Transmet les requêtes HTTP au noyau via le runtime Symfony.
 * Révision du 2026-12-18 · Date de publication à définir.
 * Copyright © 2026 Julie Brindejont. Tous droits réservés.
 * Licence propriétaire. Voir LICENSE à la racine du dépôt.
 */

declare(strict_types=1);

use App\Kernel;

require_once dirname(__DIR__) . '/vendor/autoload_runtime.php';

return function (array $context): Kernel {
    return new Kernel(
        $context['APP_ENV'],
        (bool) $context['APP_DEBUG']
    );
};
