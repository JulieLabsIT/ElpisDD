#!/usr/bin/env bash
# ElpisDD — clean-codex.sh
# Simule ou effectue le nettoyage de la page /codex.
# Révision du 2026-12-19 · Date de publication à définir.
# Copyright © 2026 Julie Brindejont. Tous droits réservés.
# Licence propriétaire. Voir LICENSE à la racine du dépôt.

set -euo pipefail

SCRIPT_DIR="$(cd -- "$(dirname -- "${BASH_SOURCE[0]}")" && pwd -P)"
exec python3 "$SCRIPT_DIR/codex_environment.py" clean "$@"
