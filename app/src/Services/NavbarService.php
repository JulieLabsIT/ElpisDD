<?php

/*
 * ElpisDD — NavbarService.php
 * Définit les entrées de navigation et identifie la page active.
 * Révision du 2026-12-22 · Date de publication à définir.
 * Copyright © 2026 Julie Brindejont. Tous droits réservés.
 * Licence propriétaire. Voir LICENSE à la racine du dépôt.
 */

declare(strict_types=1);

namespace App\Services;

final class NavbarService
{
    /**
     * @return list<array{
     *     label: string,
     *     label_phone?: string,
     *     icon: string,
     *     icon_phone?: string,
     *     mobile_primary?: bool,
     *     route?: string,
     *     active?: bool
     * }>
     */
    public function getEntries(?string $currentRoute): array
    {
        return [
            [
                'label' => 'Accueil',
                'icon' => 'house-door',
                'route' => 'app_dashboard',
                'mobile_primary' => true,
                'active' => $currentRoute === 'app_dashboard',
            ],
            [
                'label' => 'Participants',
                'icon' => 'people',
                'route' => 'app_participants',
                'active' => $currentRoute === 'app_participants',
            ],
            [
                'label' => 'Équipes',
                'icon' => 'diagram-3',
                'icon_phone' => 'people',
            ],
            [
                'label' => 'Planning',
                'icon' => 'calendar3',
                'icon_phone' => 'calendar',
                'label_phone' => 'Sessions',
            ],
            [
                'label' => 'Statistiques',
                'icon' => 'bar-chart-fill',
                'label_phone' => 'Progression',
            ],
        ];
    }
}
