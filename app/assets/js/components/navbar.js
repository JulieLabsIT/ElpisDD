// ElpisDD — navbar.js
// Coordonne le panneau mobile et le menu du compte.
// Révision du 2026-12-22 · Date de publication à définir.
// Copyright © 2026 Julie Brindejont. Tous droits réservés.
// Licence propriétaire. Voir LICENSE à la racine du dépôt.

document.addEventListener('DOMContentLoaded', () => {
    const menu = document.getElementById('elpis-mobile-menu');
    const toggle = document.querySelector('[aria-controls="elpis-mobile-menu"]');
    if (!menu || !toggle) {
        return;
    }

    // Le profil déroulant est absent en mode visiteur.
    const profile = document.querySelector('.elpis-nav-account [data-bs-toggle="dropdown"]');
    const collapse = bootstrap.Collapse.getOrCreateInstance(menu, { toggle: false });
    const desktop = window.matchMedia('(min-width: 992px)');
    let closePending = false;

    function closeMenu() {
        // Bootstrap ignore hide() pendant l’ouverture. Rejouer la demande après la transition.
        closePending = menu.classList.contains('collapsing');
        collapse.hide();
    }

    profile?.addEventListener('show.bs.dropdown', closeMenu);
    menu.addEventListener('show.bs.collapse', () => {
        if (profile) {
            bootstrap.Dropdown.getInstance(profile)?.hide();
        }
    });
    menu.addEventListener('shown.bs.collapse', () => {
        if (closePending || desktop.matches) {
            closeMenu();
        }
    });
    menu.addEventListener('hidden.bs.collapse', () => {
        closePending = false;
    });

    document.addEventListener('click', (event) => {
        if (!menu.contains(event.target) && !toggle.contains(event.target)) {
            closeMenu();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') {
            closeMenu();
            toggle.focus();
        }
    });

    desktop.addEventListener('change', (event) => {
        if (event.matches) {
            closeMenu();
        }
    });
});
