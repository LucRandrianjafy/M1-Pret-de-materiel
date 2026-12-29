<?php
function chemin_courant(): string
{
    $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}

function erreur(int $code, string $message): never
{
    http_response_code($code);

    Flight::render('erreur', [
        'code'    => $code,
        'message' => $message,
    ], 'contenu');

    Flight::render('layout', [
        'titre'  => 'Erreur ' . $code,
        'chemin' => chemin_courant(),
    ]);

    exit;
}

function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

function classe_etat(string $etat): string
{
    return match ($etat) {
        'Disponible' => 'bg-success',
        'Prêté'      => 'bg-warning text-dark',
        'En panne'   => 'bg-danger',
        default      => 'bg-secondary',
    };
}

function url(string $chemin): string
{
    return rtrim($chemin, '/') ?: '/';
}

function rediriger(string $chemin): void
{
    header('Location: ' . url($chemin));
    exit;
}

function flash(string $message): void
{
    $_SESSION['flash'] = $message;
}

function lire_flash(): ?string
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }
    $message = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $message;
}

function afficher(string $gabarit, array $donnees = [], string $titre = ''): void
{
    $donnees['titre'] = $donnees['titre'] ?? $titre;

    Flight::render($gabarit, $donnees, 'contenu');
    Flight::render('layout', [
        'titre'  => $titre,
        'chemin' => chemin_courant(),
    ]);
}