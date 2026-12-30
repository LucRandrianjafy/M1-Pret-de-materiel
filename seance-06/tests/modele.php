<?php

declare(strict_types=1);

$fichier_test = sys_get_temp_dir() . '/pret_test_' . uniqid() . '.sqlite';
define('DB_FILE', $fichier_test);

require __DIR__ . '/../config/config.php';
require __DIR__ . '/../vendor/autoload.php';
require RACINE . '/app/helpers.php';

use App\Core\Database;
use App\Models\Equipement;
use App\Models\Pret;

$pdo = Database::connecter();
$pdo->exec(file_get_contents(RACINE . '/schema.sql'));

function verifier(bool $condition, string $message): void
{
    if ($condition) {
        echo "OK   — $message\n";
    } else {
        echo "ECHEC — $message\n";
        $GLOBALS['echec'] = true;
    }
}

$echec = false;

$tous = Equipement::tous();
verifier(count($tous) === 4, 'tous() retourne 4 equipements');
verifier($tous[0]['reference'] === 'CA-007', 'tous() est trie par reference');

$recherche = Equipement::tous('Caméra');
verifier(count($recherche) === 1, 'tous("Caméra") retourne 1 equipement');
verifier($recherche[0]['reference'] === 'CA-007', 'tous("Caméra") retourne la Caméra');

$aucun = Equipement::tous('introuvable');
verifier(count($aucun) === 0, 'tous("introuvable") retourne 0 equipement');

$eq1 = Equipement::trouver(1);
verifier($eq1 !== false && $eq1['reference'] === 'VP-001', 'trouver(1) retourne VP-001');

$eq999 = Equipement::trouver(999);
verifier($eq999 === false, 'trouver(999) retourne false');

$dispos = Equipement::disponibles();
verifier(count($dispos) === 2, 'disponibles() retourne 2 equipements');
foreach ($dispos as $e) {
    verifier($e['etat'] === 'Disponible', "disponibles() : {$e['reference']} est Disponible");
}

verifier(Equipement::estDisponible(1) === true, 'estDisponible(1) === true');
verifier(Equipement::estDisponible(2) === false, 'estDisponible(2) === false');

$decompte = Equipement::decompte();
verifier($decompte['Disponible'] === 2, 'decompte() : 2 Disponible');
verifier($decompte['Prêté'] === 1, 'decompte() : 1 Prêté');
verifier($decompte['En panne'] === 1, 'decompte() : 1 En panne');

$prets_eq1 = Pret::deEquipement(1);
verifier(count($prets_eq1) === 2, 'deEquipement(1) retourne 2 prets');

$erreurs = Pret::valider([
    'emprunteur'    => 'Jean Dupont',
    'email'         => 'jean@example.com',
    'equipement_id' => 1,
    'date_sortie'   => '2025-01-10',
    'date_retour'   => '2025-01-20',
]);
verifier($erreurs === [], 'valider() : cas valide, aucune erreur');

$erreurs = Pret::valider([
    'emprunteur'    => 'Jean Dupont',
    'email'         => 'abc',
    'equipement_id' => 1,
    'date_sortie'   => '2025-01-10',
    'date_retour'   => '2025-01-20',
]);
verifier(count($erreurs) === 1, 'valider() : e-mail invalide, 1 erreur');

$erreurs = Pret::valider([
    'emprunteur'    => 'Jean Dupont',
    'email'         => 'jean@example.com',
    'equipement_id' => 2,
    'date_sortie'   => '2025-01-10',
    'date_retour'   => '2025-01-20',
]);
verifier(count($erreurs) === 1, 'valider() : equipement deja prete, 1 erreur');

$erreurs = Pret::valider([
    'emprunteur'    => 'Jean Dupont',
    'email'         => 'jean@example.com',
    'equipement_id' => 1,
    'date_sortie'   => '2025-01-01',
    'date_retour'   => '2025-01-20',
]);
verifier(count($erreurs) === 1, 'valider() : pret > 14 jours, 1 erreur');

Pret::enregistrer([
    'emprunteur'    => 'Test',
    'email'         => 'test@example.com',
    'equipement_id' => 1,
    'date_sortie'   => '2025-02-01',
    'date_retour'   => '2025-02-10',
    'remarques'     => '',
]);

$eq1_apres = Equipement::trouver(1);
verifier($eq1_apres['etat'] === 'Prêté', 'enregistrer() : equipement 1 passe a Prêté');
verifier(count(Pret::deEquipement(1)) === 3, 'enregistrer() : 3 prets pour l\'equipement 1');

Pret::rendre(1);

$eq1_rendu = Equipement::trouver(1);
verifier($eq1_rendu['etat'] === 'Disponible', 'rendre() : equipement 1 redevient Disponible');

Database::fermer();
$pdo = null;
unlink($fichier_test);

if ($echec) {
    exit(1);
}

exit(0);