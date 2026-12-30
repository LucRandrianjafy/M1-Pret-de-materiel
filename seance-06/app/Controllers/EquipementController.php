<?php
namespace App\Controllers;

use Flight;
use App\Models\Equipement;
use App\Models\Pret;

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

        afficher('list', [
            'equipements' => $equipements,
            'q'           => $q,
            'etat'        => $etat,
            'titre'       => 'Équipements',
        ], 'Équipements');
    }

    public static function detail(string $id): void
    {
        $id = (int) $id;
        $equipement = Equipement::trouver($id);

        if ($equipement === false) {
            Flight::notFound();
            return;
        }

        afficher('detail', [
            'equipement' => $equipement,
            'prets'      => Pret::deEquipement($id),
            'titre'      => $equipement['designation'],
        ], $equipement['designation']);
    }
}