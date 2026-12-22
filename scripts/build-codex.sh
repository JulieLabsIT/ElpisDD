#!/usr/bin/env bash
# ElpisDD — build-codex.sh
# Prépare le miroir Twig, SCSS et JavaScript de la page /codex.
# Révision du 2026-12-22 · Date de publication à définir.
# Copyright © 2026 Julie Brindejont. Tous droits réservés.
# Licence propriétaire. Voir LICENSE à la racine du dépôt.

set -euo pipefail

SCRIPT_DIR="$(cd -- "$(dirname -- "${BASH_SOURCE[0]}")" && pwd -P)"
exec python3 "$SCRIPT_DIR/codex_environment.py" build "$@"
