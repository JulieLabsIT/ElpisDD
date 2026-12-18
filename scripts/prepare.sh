#!/usr/bin/env bash
# ElpisDD — prepare.sh
# Installe les dépendances, compile les ressources et initialise Symfony.
# Révision du 2026-12-18 · Date de publication à définir.
# Copyright © 2026 Julie Brindejont. Tous droits réservés.
# Licence propriétaire. Voir LICENSE à la racine du dépôt.

set -euo pipefail

# ============================================================
# ElpisDD - Préparation de l'environnement applicatif
# ============================================================

ROOT_DIR="$(cd -- "$(dirname -- "${BASH_SOURCE[0]}")/.." && pwd)"

PHP_CONTAINER="elpisdd-php"
PHP_USER="${HOST_USERNAME:-$(id -un)}"
PHP_WORKDIR="${PHP_WORKDIR:-/workspace/app}"

run_php() {
    docker exec \
        --user "${PHP_USER}" \
        --workdir "${PHP_WORKDIR}" \
        "${PHP_CONTAINER}" \
        "$@"
}

run_node() {
    docker compose \
        --project-directory "${ROOT_DIR}" \
        -f "${ROOT_DIR}/compose.yml" \
        run --rm -T --no-deps node "$@"
}

echo "============================================"
echo " ElpisDD - Préparation de l'environnement"
echo "============================================"

# Vérification du conteneur PHP.
echo "[INFO] Vérification du conteneur PHP..."

if [[ "$(docker inspect \
    --format '{{.State.Running}}' \
    "${PHP_CONTAINER}" 2>/dev/null)" != "true" ]]; then

    echo "[ERREUR] Le conteneur PHP n'est pas démarré."
    exit 1
fi

# Vérification de l'utilisateur.
echo "[INFO] Vérification de l'utilisateur..."

run_php id

# Vérification du répertoire applicatif.
echo "[INFO] Vérification du répertoire applicatif..."

run_php test -f composer.json
run_php test -w .

# Installation des dépendances PHP.
echo "[COMPOSER] Installation des dépendances..."

run_php composer install \
    --no-interaction \
    --prefer-dist

# Installation et publication des dépendances frontend.

if [[ -f "${ROOT_DIR}/app/package.json" ]]; then

    echo "[NPM] Installation des dépendances & Publication des ressources frontend..."

    run_node sh -c 'npm ci && npm run build'

fi

# Initialisation de Symfony.
if run_php test -f bin/console; then

    echo "[SYMFONY] Nettoyage du cache..."

    run_php php bin/console cache:clear

    echo "[SYMFONY] Validation du Kernel..."

    run_php php bin/console about
fi

echo ""
echo "[OK] Environnement applicatif opérationnel."