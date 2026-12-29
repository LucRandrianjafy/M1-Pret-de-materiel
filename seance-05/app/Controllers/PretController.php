<?php
namespace App\Controllers;

use Flight;
use Throwable;
use App\Models\Equipement;
use App\Models\Pret;

class PretController
{
    public static function formulaire(): void
    {
        $equipements = Equipement::disponibles();
        $equipement_selectionne = (int) (Flight::request()->query->equipement ?? 0);

        afficher('form', [
            'equipements'            => $equipements,
            'equipement_selectionne' => $equipement_selectionne,
            'erreurs'                => [],
            'ancien'                 => [],
        ], 'Nouveau prêt');
    }

    public static function enregistrer(): void
    {
        $data = Flight::request()->data;

        $valeurs = [
            'emprunteur'    => trim((string) ($data->emprunteur ?? '')),
            'email'         => trim((string) ($data->email ?? '')),
            'equipement_id' => (int) ($data->equipement_id ?? 0),
            'date_sortie'   => trim((string) ($data->date_sortie ?? '')),
            'date_retour'   => trim((string) ($data->date_retour ?? '')),
            'remarques'     => trim((string) ($data->remarques ?? '')),
        ];
        $erreurs = Pret::valider($valeurs);

        if (empty($erreurs)) {
            try {
                Pret::enregistrer($valeurs);

                flash('Prêt enregistré.');
                Flight::redirect('/equipements/' . $valeurs['equipement_id']);
                return;
            } catch (Throwable $e) {
                error_log((string) $e);
                $erreurs[] = "Erreur lors de l'enregistrement du prêt. Veuillez réessayer.";
            }
        }

        afficher('form', [
            'equipements'            => Equipement::disponibles(),
            'equipement_selectionne' => $valeurs['equipement_id'],
            'erreurs'                => $erreurs,
            'ancien'                 => [
                'emprunteur'  => $valeurs['emprunteur'],
                'email'       => $valeurs['email'],
                'date_sortie' => $valeurs['date_sortie'],
                'date_retour' => $valeurs['date_retour'],
                'remarques'   => $valeurs['remarques'],
            ],
        ], 'Nouveau prêt');
    }

    public static function retour(string $id): void
    {
        Pret::rendre((int) $id);

        flash('Retour enregistré.');
        Flight::redirect('/equipements');
        return;
    }

    public static function retards(): void
    {
        $prets = Pret::enRetard();

        afficher('retards', [
            'prets' => $prets,
        ], 'Prêts en retard');
    }
}