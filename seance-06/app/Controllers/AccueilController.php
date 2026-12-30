<?php
namespace App\Controllers;

use Flight;

class AccueilController
{
    public static function index(): void
    {
        afficher('accueil', [
            'titre' => NOM_APPLICATION,
        ], NOM_APPLICATION);
    }
}