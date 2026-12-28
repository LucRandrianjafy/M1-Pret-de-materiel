<?php

function action_accueil(): void
{
    $contenu = vue('accueil', [], NOM_APPLICATION);

    echo vue('layout', [
        'contenu' => $contenu,
    ], NOM_APPLICATION);
}


function action_liste(): void
{
    $pdo = connecter();

    $q    = $_GET['q'] ?? '';
    $etat = $_GET['etat'] ?? '';

    $sql    = "SELECT * FROM equipements WHERE 1 = 1";
    $params = [];

    if ($q !== '') {
        $sql .= " AND designation LIKE :q";
        $params[':q'] = '%' . $q . '%';
    }

    if ($etat !== '') {
        $sql .= " AND etat = :etat";
        $params[':etat'] = $etat;
    }

    $sql .= " ORDER BY reference";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $equipements = $stmt->fetchAll();

    $contenu = vue('list', [
        'equipements' => $equipements,
        'q'           => $q,
        'etat'        => $etat,
    ], 'Équipements');

    echo vue('layout', [
        'page_active' => 'equipements',
        'contenu'     => $contenu,
    ], 'Équipements');
}

function action_detail(int $id): void
{
    $pdo = connecter();
    $stmt = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
    $stmt->execute([$id]);
    $equipement = $stmt->fetch();

    if ($equipement === false) {
        erreur(404, 'Équipement introuvable.');
    }

    $contenu = vue('detail', [
        'equipement' => $equipement,
    ], $equipement['designation']);

    echo vue('layout', [
        'page_active' => 'equipements',
        'contenu'     => $contenu,
    ], $equipement['designation']);
}

function action_formulaire(): void
{
    $pdo = connecter();

    $equipements = $pdo->query(
        "SELECT id, reference, designation FROM equipements
         WHERE etat = 'Disponible' ORDER BY reference"
    )->fetchAll();

    $equipement_selectionne = (int) ($_GET['equipement'] ?? 0);

    $contenu = vue('form', [
        'equipements'            => $equipements,
        'equipement_selectionne' => $equipement_selectionne,
        'erreurs'                => [],
        'ancien'                 => [],
    ], 'Nouveau prêt');

    echo vue('layout', [
        'contenu' => $contenu,
    ], 'Nouveau prêt');
}

function action_enregistrer(): void
{
    $pdo = connecter();

    $emprunteur  = trim($_POST['emprunteur'] ?? '');
    $email       = trim($_POST['email'] ?? '');
    $equipement  = (int) ($_POST['equipement_id'] ?? 0);
    $date_sortie = $_POST['date_sortie'] ?? '';
    $date_retour = $_POST['date_retour'] ?? '';
    $remarques   = trim($_POST['remarques'] ?? '');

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
    } else {
        $check = $pdo->prepare("SELECT etat FROM equipements WHERE id = :id");
        $check->execute([':id' => $equipement]);
        $etat = $check->fetchColumn();

        if ($etat === false) {
            $erreurs[] = "L'équipement sélectionné n'existe pas.";
        } elseif ($etat !== 'Disponible') {
            $erreurs[] = "Cet équipement n'est pas disponible.";
        }
    }
    if ($date_sortie === '' || $date_retour === '') {
        $erreurs[] = "Les dates de sortie et de retour sont obligatoires.";
    } elseif ($date_retour < $date_sortie) {
        $erreurs[] = "La date de retour doit être postérieure ou égale à la date de sortie.";
    }

    if (empty($erreurs)) {
        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare(
                "INSERT INTO prets
                    (equipement_id, emprunteur, email,
                     date_sortie, date_retour_prevue, remarques)
                 VALUES
                    (:equipement_id, :emprunteur, :email,
                     :date_sortie, :date_retour, :remarques)"
            );
            $stmt->execute([
                ':equipement_id' => $equipement,
                ':emprunteur'    => $emprunteur,
                ':email'         => $email,
                ':date_sortie'   => $date_sortie,
                ':date_retour'   => $date_retour,
                ':remarques'     => $remarques !== '' ? $remarques : null,
            ]);

            $pdo->prepare(
                "UPDATE equipements SET etat = 'Prêté' WHERE id = :id"
            )->execute([':id' => $equipement]);

            $pdo->commit();

            flash('Prêt enregistré.');

            rediriger('/equipements/' . $equipement);
        } catch (PDOException $e) {
            $pdo->rollBack();
            $erreurs[] = "Erreur lors de l'enregistrement du prêt. Veuillez réessayer.";
        }
    }

    $equipements = $pdo->query(
        "SELECT id, reference, designation FROM equipements
         WHERE etat = 'Disponible' ORDER BY reference"
    )->fetchAll();

    $contenu = vue('form', [
        'equipements'            => $equipements,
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

    echo vue('layout', [
        'contenu' => $contenu,
    ], 'Nouveau prêt');
}

function action_retour(int $id): void
{
    $pdo = connecter();

    $stmt = $pdo->prepare(
        "UPDATE prets SET date_retour_effective = datetime('now')
         WHERE equipement_id = ? AND date_retour_effective IS NULL"
    );
    $stmt->execute([$id]);

    $pdo->prepare(
        "UPDATE equipements SET etat = 'Disponible' WHERE id = ?"
    )->execute([$id]);

    flash('Retour enregistré.');

    rediriger('/equipements');
}