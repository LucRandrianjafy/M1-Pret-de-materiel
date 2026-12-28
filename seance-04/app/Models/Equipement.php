<?php
namespace App\Models;

use App\Core\Database;

class Equipement
{
    public static function trouver(int $id): array|false
    {
        $stmt = Database::connecter()->prepare('SELECT * FROM equipements WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public static function tous(string $recherche = ''): array
    {
        if ($recherche === '') {
            return Database::connecter()
                ->query('SELECT * FROM equipements ORDER BY reference')
                ->fetchAll();
        }

        $stmt = Database::connecter()->prepare(
            'SELECT * FROM equipements WHERE designation LIKE :recherche ORDER BY reference'
        );
        $stmt->execute([':recherche' => '%' . $recherche . '%']);
        return $stmt->fetchAll();
    }

    public static function disponibles(): array
    {
        $stmt = Database::connecter()->prepare(
            "SELECT * FROM equipements WHERE etat = :etat ORDER BY reference"
        );
        $stmt->execute([':etat' => 'Disponible']);
        return $stmt->fetchAll();
    }

    public static function estDisponible(int $id): bool
    {
        $stmt = Database::connecter()->prepare(
            'SELECT etat FROM equipements WHERE id = :id'
        );
        $stmt->execute([':id' => $id]);
        $etat = $stmt->fetchColumn();
        return $etat === 'Disponible';
    }

    public static function decompte(): array
    {
        $stmt = Database::connecter()->query(
            'SELECT etat, COUNT(*) AS nombre FROM equipements GROUP BY etat'
        );
        $resultat = [];
        foreach ($stmt->fetchAll() as $ligne) {
            $resultat[$ligne['etat']] = (int) $ligne['nombre'];
        }
        return $resultat;
    }
}