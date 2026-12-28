<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;

class PretController extends Controller
{
    public function formulaire(): void
    {
        $equipements = Equipement::disponibles();
        $equipement_selectionne = (int) $this->requete->get('equipement', '0');

        $this->vue('form', [
            'equipements'            => $equipements,
            'equipement_selectionne' => $equipement_selectionne,
            'erreurs'                => [],
            'ancien'                 => [],
        ], 'Nouveau prêt');
    }

    public function enregistrer(): void
    {
        $emprunteur  = $this->requete->post('emprunteur');
        $email       = $this->requete->post('email');
        $equipement  = (int) $this->requete->post('equipement_id');
        $date_sortie = $this->requete->post('date_sortie');
        $date_retour = $this->requete->post('date_retour');
        $remarques   = $this->requete->post('remarques');

        $erreurs = [];

        if ($emprunteur === '') {
            $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
        }
        if ($email === '') {
            $erreurs[] = "L'adresse e-mail est obligatoire.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreurs[] = "L'adresse e-mail est invalide.";
        }
        if ($equipement <= 0) {
            $erreurs[] = "Veuillez choisir un équipement.";
        } elseif (Equipement::trouver($equipement) === false) {
            $erreurs[] = "L'équipement sélectionné n'existe pas.";
        } elseif (!Equipement::estDisponible($equipement)) {
            $erreurs[] = "Cet équipement n'est pas disponible.";
        }
        if ($date_sortie === '' || $date_retour === '') {
            $erreurs[] = "Les dates de sortie et de retour sont obligatoires.";
        } elseif ($date_retour < $date_sortie) {
            $erreurs[] = "La date de retour doit être postérieure ou égale à la date de sortie.";
        }

        if (empty($erreurs)) {
            try {
                Pret::creer(
                    $equipement,
                    $emprunteur,
                    $email,
                    $date_sortie,
                    $date_retour,
                    $remarques !== '' ? $remarques : null
                );
                Equipement::marquerPrete($equipement);

                flash('Prêt enregistré.');
                $this->rediriger('/equipements/' . $equipement);
            } catch (Throwable $e) {
                $erreurs[] = "Erreur lors de l'enregistrement du prêt. Veuillez réessayer.";
            }
        }

        $this->vue('form', [
            'equipements'            => Equipement::disponibles(),
            'equipement_selectionne' => $equipement,
            'erreurs'                => $erreurs,
            'ancien'                 => [
                'emprunteur'  => $emprunteur,
                'email'       => $email,
                'date_sortie' => $date_sortie,
                'date_retour' => $date_retour,
                'remarques'   => $remarques,
            ],
        ], 'Nouveau prêt');
    }

    public function retour(int $id): void
    {
        Pret::marquerRetour($id);
        Equipement::marquerDisponible($id);

        flash('Retour enregistré.');
        $this->rediriger('/equipements');
    }

    public function retards(): void
    {
        $prets = Pret::enRetard();

        $this->vue('retards', [
            'prets' => $prets,
        ], 'Prêts en retard');
    }
}