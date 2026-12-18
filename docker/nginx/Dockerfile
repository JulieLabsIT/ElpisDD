# ElpisDD — Dockerfile
# Prépare l’image du serveur web Nginx.
# Révision du 2026-12-18 · Date de publication à définir.
# Copyright © 2026 Julie Brindejont. Tous droits réservés.
# Licence propriétaire. Voir LICENSE à la racine du dépôt.

# Image officielle Nginx basée sur Alpine Linux
FROM nginx:stable-alpine

# Métadonnées de l'image
LABEL org.opencontainers.image.title="ElpisDD - Nginx"
LABEL org.opencontainers.image.description="Serveur web de l'application ElpisDD"

# Installation de la configuration Nginx
COPY docker/nginx/default.conf /etc/nginx/conf.d/default.conf

# Définition du répertoire de travail
WORKDIR /var/www/html

# Déclaration du port HTTP
EXPOSE 80