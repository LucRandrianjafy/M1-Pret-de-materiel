<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class Pret
{    
    public static function deEquipement(int $id): array
    {
        $stmt = Database::connecter()->prepare(
            "SELECT emprunteur, date_sortie, date_retour_prevue, date_retour_effective
             FROM prets
             WHERE equipement_id = :id
             ORDER BY date_sortie DESC"
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetchAll();
    }

    public static function valider(array $valeurs): array
    {
        $erreurs = [];

        $emprunteur  = trim($valeurs['emprunteur'] ?? '');
        $email       = trim($valeurs['email'] ?? '');
        $equipement  = (int) ($valeurs['equipement_id'] ?? 0);
        $date_sortie = $valeurs['date_sortie'] ?? '';
        $date_retour = $valeurs['date_retour'] ?? '';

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
        } elseif ((strtotime($date_retour) - strtotime($date_sortie)) / 86400 > 14) {
            $erreurs[] = "Un prêt ne peut pas dépasser 14 jours.";
        }

        return $erreurs;
    }
    
    public static function enregistrer(array $valeurs): void
    {
        $pdo = Database::connecter();
        $pdo->beginTransaction();

        try {
            $stmt = $pdo->prepare(
                "INSERT INTO prets
                    (equipement_id, emprunteur, email,
                     date_sortie, date_retour_prevue, remarques)
                 VALUES
                    (:equipement_id, :emprunteur, :email,
                     :date_sortie, :date_retour, :remarques)"
            );
            $stmt->execute([
                ':equipement_id' => (int) $valeurs['equipement_id'],
                ':emprunteur'    => trim($valeurs['emprunteur']),
                ':email'         => trim($valeurs['email']),
                ':date_sortie'   => $valeurs['date_sortie'],
                ':date_retour'   => $valeurs['date_retour'],
                ':remarques'     => ($valeurs['remarques'] ?? '') !== ''
                    ? trim($valeurs['remarques'])
                    : null,
            ]);

            $stmt = $pdo->prepare(
                "UPDATE equipements SET etat = 'Prêté' WHERE id = :id"
            );
            $stmt->execute([':id' => (int) $valeurs['equipement_id']]);

            $pdo->commit();
        } catch (\Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public static function rendre(int $equipement_id): void
    {
        $pdo = Database::connecter();
        $pdo->beginTransaction();

        try {
            $stmt = $pdo->prepare(
                "UPDATE prets SET date_retour_effective = datetime('now')
                 WHERE equipement_id = :id AND date_retour_effective IS NULL"
            );
            $stmt->execute([':id' => $equipement_id]);

            $stmt = $pdo->prepare(
                "UPDATE equipements SET etat = 'Disponible' WHERE id = :id"
            );
            $stmt->execute([':id' => $equipement_id]);

            $pdo->commit();
        } catch (\Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }
    
    public static function enRetard(): array
    {
        $stmt = Database::connecter()->query(
            "SELECT p.id, p.emprunteur, p.email,
                    p.date_sortie, p.date_retour_prevue,
                    e.reference, e.designation, e.id AS equipement_id
            FROM prets p
            JOIN equipements e ON e.id = p.equipement_id
            WHERE p.date_retour_effective IS NULL
            AND p.date_retour_prevue < date('now')
            ORDER BY p.date_retour_prevue"
        );
        return $stmt->fetchAll();
    }
}