<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;

class EquipementController extends Controller
{
    public function liste(): void
    {
        $q    = $this->requete->get('q');
        $etat = $this->requete->get('etat');

        $equipements = Equipement::tous($q);

        if ($etat !== '') {
            $equipements = array_filter(
                $equipements,
                fn ($e) => $e['etat'] === $etat
            );
        }

        $this->vue('list', [
            'equipements' => $equipements,
            'q'           => $q,
            'etat'        => $etat,
        ], 'Équipements');
    }

    public function detail(int $id): void
    {
        $equipement = Equipement::trouver($id);

        if ($equipement === false) {
            $this->erreur(404, 'Équipement introuvable.');
        }

        $this->vue('detail', [
            'equipement' => $equipement,
        ], $equipement['designation']);
    }
}