#!/usr/bin/env bash
# ElpisDD — update-css.sh
# Compile les styles SCSS une fois ou surveille leurs modifications.
# Révision du 2026-12-18 · Date de publication à définir.
# Copyright © 2026 Julie Brindejont. Tous droits réservés.
# Licence propriétaire. Voir LICENSE à la racine du dépôt.

set -euo pipefail

# Détermination du répertoire racine du projet.
ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"

# Exécution d'une commande dans un conteneur Node.js temporaire.
run_node() {
    docker compose \
        --project-directory "${ROOT_DIR}" \
        -f "${ROOT_DIR}/compose.yml" \
        run --rm -T --no-deps node "$@"
}

# Compilation des ressources SCSS.

case "${1:-}" in
    --watch|-w)
        echo "[SCSS] Surveillance des modifications..."
        run_node npm run watch:scss
        ;;

    "")
        echo "[SCSS] Compilation des feuilles de style..."
        run_node npm run build:scss
        echo "[SCSS] Compilation terminée avec succès."
        ;;

    *)
        echo "Usage: $0 [--watch|-w]" >&2
        exit 1
        ;;
esac
