<?php

/*
 * ElpisDD — test-bdd.php
 * Vérifie la connexion à PostgreSQL depuis le prototype PHP.
 * Révision du 2026-12-18 · Date de publication à définir.
 * Copyright © 2026 Julie Brindejont. Tous droits réservés.
 * Licence propriétaire. Voir LICENSE à la racine du dépôt.
 */

declare(strict_types=1);

header('Content-Type: text/plain; charset=utf-8');

$host = getenv('DB_HOST');
$port = getenv('DB_PORT') ?: '5432';
$dbname = getenv('DB_NAME');
$user = getenv('DB_USER');

$password = trim(
    file_get_contents('/run/secrets/elpisdd_password_bdd')
);

$dsn = sprintf(
    'pgsql:host=%s;port=%s;dbname=%s;connect_timeout=5',
    $host,
    $port,
    $dbname
);

try {
    $pdo = new PDO($dsn, $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false
    ]);

    echo "Connexion à PostgreSQL réussie !\n\n";

    $resultat = $pdo->query("
        SELECT
            current_database() AS database,
            current_user AS utilisateur,
            inet_server_addr() AS adresse,
            inet_server_port() AS port,
            version() AS version
    ")->fetch();

    print_r($resultat);

} catch (PDOException $exception) {
    http_response_code(500);

    echo "Échec de la connexion à PostgreSQL.\n";
    echo $exception->getMessage();
}