<?php
namespace App\Core;

abstract class Controller
{
    protected Request $requete;

    public function __construct(Request $requete)
    {
        $this->requete = $requete;
    }

    protected function vue(string $gabarit, array $donnees = [], string $titre = ''): void
    {
        $contenu = vue($gabarit, $donnees, $titre);
        echo vue('layout', ['contenu' => $contenu], $titre);
    }

    protected function rediriger(string $chemin): never
    {
        rediriger($chemin);
    }

    protected function erreur(int $code, string $message): never
    {
        erreur($code, $message);
    }
}