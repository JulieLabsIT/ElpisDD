<?php

declare(strict_types=1);

$application = "ElpisDD";
$version = "0.1.0";

$a = 10;
$b = 20;

$resultat = $a + $b;

$message = sprintf(
    "%s - Version %s - Résultat : %d",
    $application,
    $version,
    $resultat
);

echo $message;