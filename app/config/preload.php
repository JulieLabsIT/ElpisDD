<?php

/*
 * ElpisDD — preload.php
 * Charge les fichiers de préchargement produits par le cache de production.
 * Révision du 2026-12-18 · Date de publication à définir.
 * Copyright © 2026 Julie Brindejont. Tous droits réservés.
 * Licence propriétaire. Voir LICENSE à la racine du dépôt.
 */

foreach (glob(dirname(__DIR__) . '/var/cache/prod/*.preload.php') ?: [] as $file) {
    require $file;
}
