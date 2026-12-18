#!/usr/bin/env bash
# ElpisDD — clean.sh
# Nettoie les fichiers temporaires et, en mode complet, les dépendances installées.
# Révision du 2026-12-18 · Date de publication à définir.
# Copyright © 2026 Julie Brindejont. Tous droits réservés.
# Licence propriétaire. Voir LICENSE à la racine du dépôt.

set -euo pipefail

# ============================================================
# ElpisDD - Nettoyage de l'environnement applicatif
# ============================================================

ROOT_DIR="$(cd -- "$(dirname -- "${BASH_SOURCE[0]}")/.." && pwd)"
APP_DIR="${ROOT_DIR}/app"

FULL_CLEAN=false

case "${1:-}" in
    --full)
        FULL_CLEAN=true
        ;;
    "")
        ;;
    *)
        echo "Usage : $0 [--full]"
        exit 1
        ;;
esac

if [[ ! -f "${APP_DIR}/composer.json" ]]; then
    echo "[ERREUR] Répertoire applicatif invalide."
    exit 1
fi

clean_directory() {
    local directory="$1"

    if [[ -d "${directory}" ]]; then
        echo "[NETTOYAGE] ${directory}"
        rm -rf -- "${directory}"
    else
        echo "[IGNORÉ] ${directory}"
    fi
}

echo "============================================"
echo " ElpisDD - Nettoyage"
echo "============================================"

# Nettoyage des fichiers générés par Symfony.
clean_directory "${APP_DIR}/var/cache"
clean_directory "${APP_DIR}/var/log"

# Nettoyage de la référence de configuration Symfony.
rm -f -- "${APP_DIR}/config/reference.php"

# Nettoyage complet des dépendances.
if [[ "${FULL_CLEAN}" == true ]]; then
    clean_directory "${APP_DIR}/vendor"
    clean_directory "${APP_DIR}/node_modules"
    clean_directory "${APP_DIR}/public/assets/vendor"
fi

echo ""
echo "[OK] Nettoyage terminé."

# Affichage de l'état du dépôt.
git -C "${ROOT_DIR}" status --short