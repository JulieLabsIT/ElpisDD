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

# Options de compilation
SAMPLE=false
WATCH=false

# Analyse des arguments transmis au script
for arg in "$@"; do
    case "$arg" in
        --sample|-s)
            SAMPLE=true
            ;;

        --watch|-w)
            WATCH=true
            ;;

        *)
            echo "Argument inconnu : $arg" >&2
            echo "Usage: $0 [--sample|-s] [--watch|-w]" >&2
            exit 1
            ;;
    esac
done

# Détermination de la commande npm à exécuter
if [[ "$WATCH" == true ]]; then
    COMMAND="watch:scss"
else
    COMMAND="build:scss"
fi

# Sélection des feuilles de style de démonstration
if [[ "$SAMPLE" == true ]]; then
    COMMAND="${COMMAND}:sample"
    echo "[SCSS] Environnement de démonstration."
else
    echo "[SCSS] Environnement applicatif."
fi

# Exécution de la commande
if [[ "$WATCH" == true ]]; then
    echo "[SCSS] Surveillance des modifications..."
    run_node npm run "$COMMAND"
else
    echo "[SCSS] Compilation des feuilles de style..."

    if run_node npm run "$COMMAND"; then
        echo "[SCSS] Compilation terminée avec succès."
    else
        echo "[SCSS] Échec de la compilation." >&2
        exit 1
    fi
fi
