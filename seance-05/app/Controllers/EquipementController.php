<?php
namespace App\Controllers;

use Flight;
use App\Models\Equipement;

class EquipementController
{
    public static function liste(): void
    {
        $q    = trim((string) (Flight::request()->query->q ?? ''));
        $etat = trim((string) (Flight::request()->query->etat ?? ''));

        $equipements = Equipement::tous($q);

        if ($etat !== '') {
            $equipements = array_filter(
                $equipements,
                fn ($e) => $e['etat'] === $etat
            );
        }

        Flight::render('list', [
            'equipements' => $equipements,
            'q'           => $q,
            'etat'        => $etat,
            'titre'       => 'Équipements',
        ]);
    }

    public static function detail(int $id): void
    {
        $equipement = Equipement::trouver($id);

        if ($equipement === false) {
            Flight::notFound();
            return;
        }

        Flight::render('detail', [
            'equipement' => $equipement,
            'titre'      => $equipement['designation'],
        ]);
    }
}