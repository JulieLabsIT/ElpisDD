#!/usr/bin/env bash
# ElpisDD — rebuild.sh
# Reconstruit les images Nginx et PHP, puis redémarre le service ElpisDD.
# Révision du 2026-12-21 · Date de publication à définir.
# Copyright © 2026 Julie Brindejont. Tous droits réservés.
# Licence propriétaire. Voir LICENSE à la racine du dépôt.

set -euo pipefail

ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
SERVICE="labspace-elpisdd.service"

cd "${ROOT_DIR}"

echo "[DOCKER] Reconstruction des images..."
docker compose build "$@" nginx php

echo "[SYSTEMD] Redémarrage d'ElpisDD..."
sudo systemctl restart "${SERVICE}"

echo "[DOCKER] État des conteneurs..."
docker compose ps

echo "[INFO] Reconstruction terminée avec succès."