<?php
function chemin_courant(): string
{
    $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}


// Échappe un texte avant affichage dans une page HTML
function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

function dateValide(string $texte): bool
{
    $date = DateTime::createFromFormat('!Y-m-d', $texte);
    return $date !== false && $date->format('Y-m-d') === $texte;
}

function url(string $chemin = '/'): string
{
    return '/' . ltrim($chemin, '/');
}

function dateFr(string $date): string
{
    return date('d/m/Y', strtotime($date));
}

function classe_etat(string $etat): string
{
    return match ($etat) {
        'Disponible' => 'text-bg-success',
        'Prêté'      => 'text-bg-warning',
        default      => 'text-bg-danger',
    };
}

function vue(string $gabarit, array $donnees = [], string $titre = ''): void
{
    extract($donnees, EXTR_SKIP);
    ob_start();
    require RACINE . '/templates/' . $gabarit . '.php';
    $contenu = ob_get_clean();
    require RACINE . '/templates/layout.php';
}

function rediriger(string $chemin): never
{
    header('Location: ' . url($chemin));
    exit;
}

function erreur(int $code, string $message): never
{
    http_response_code($code);
    vue('erreur', ['code' => $code, 'message' => $message], 'Erreur ' . $code);
    exit;
}
