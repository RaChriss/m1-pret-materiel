<?php
function repartir(string $methode, string $chemin, array $routes): void
{
    $methodes = [];

    foreach ($routes as [$methode_route, $motif, $action]) {
        if (preg_match($motif, $chemin, $trouve) !== 1) {
            continue;
        }
        $methodes[] = $methode_route;

        if ($methode_route !== $methode) {
            continue;
        }

        array_shift($trouve);
        $action(...array_map('intval', $trouve));
        return;
    }

    if ($methodes !== []) {
        header('Allow: ' . implode(', ', $methodes));
        erreur(405, 'Méthode non autorisée pour cette adresse.');
    }
    erreur(404, 'Page introuvable.');
}