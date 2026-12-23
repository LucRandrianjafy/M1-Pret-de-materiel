<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$erreurs = [];
$succes  = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $emprunteur  = trim($_POST['emprunteur'] ?? '');
    $email       = trim($_POST['email'] ?? '');
    $equipement  = (int) ($_POST['equipement'] ?? 0);
    $date_sortie = $_POST['date_sortie'] ?? '';
    $date_retour = $_POST['date_retour'] ?? '';
    $remarques   = trim($_POST['remarques'] ?? '');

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
        $check = $pdo->prepare(
            "SELECT etat FROM equipements WHERE id = :id"
        );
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

            header('Location: detail.php?id=' . $equipement);
            exit;
        } catch (PDOException $e) {
            $pdo->rollBack();
            $erreurs[] = "Erreur lors de l'enregistrement du prêt. Veuillez réessayer.";
        }
    }
}

$equipement_selectionne = (int) ($_POST['equipement'] ?? $_GET['equipement'] ?? 0);

$equipements = $pdo->query(
    "SELECT id, reference, designation FROM equipements
     WHERE etat = 'Disponible' ORDER BY reference"
)->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'GET' && $equipement_selectionne > 0) {
    $ids_disponibles = array_column($equipements, 'id');
    if (!in_array($equipement_selectionne, $ids_disponibles, true)) {
        $erreurs[] = "L'équipement demandé n'est pas disponible.";
    }
}

$titre_page  = 'Nouveau prêt';
$page_active = 'pret';
require __DIR__ . '/inc/header.php';
?>

  <main class="container my-4">
    <h2 class="mb-4">Nouveau prêt</h2>

    <?php if (!empty($erreurs)): ?>
        <div class="alert alert-danger" role="alert">
            <ul class="mb-0">
                <?php foreach ($erreurs as $err): ?>
                    <li><?= e($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="" method="post">

    <div class="mb-3">
        <label class="form-label" for="emprunteur">Nom de l'emprunteur</label>
        <input class="form-control" type="text" id="emprunteur" name="emprunteur" required
               value="<?= e($_POST['emprunteur'] ?? '') ?>">
    </div>

    <div class="mb-3">
        <label class="form-label" for="email">E-mail</label>
        <input class="form-control" type="email" id="email" name="email" required
               value="<?= e($_POST['email'] ?? '') ?>">
    </div>

    <div class="mb-3">
        <label class="form-label" for="equipement">Équipement</label>
        <select class="form-select" id="equipement" name="equipement" required>
          <option value="">-- Choisir un équipement --</option>
          <?php foreach ($equipements as $eq): ?>
              <option value="<?= (int) $eq['id'] ?>"
                  <?= $equipement_selectionne === (int) $eq['id'] ? 'selected' : '' ?>>
                  <?= e($eq['reference']) ?> — <?= e($eq['designation']) ?>
              </option>
          <?php endforeach; ?>
        </select>
    </div>

    <div class="row mb-3">
      <div class="col-md-6 mb-3 mb-md-0">
        <label class="form-label" for="date_sortie">Date de sortie</label>
        <input class="form-control" type="date" id="date_sortie" name="date_sortie" required
               value="<?= e($_POST['date_sortie'] ?? '') ?>">
      </div>

      <div class="col-md-6">
        <label class="form-label" for="date_retour">Retour prévu</label>
        <input class="form-control" type="date" id="date_retour" name="date_retour" required
               value="<?= e($_POST['date_retour'] ?? '') ?>">
      </div>
    </div>

    <div class="mb-3">
        <label class="form-label" for="remarques">Remarques</label>
        <textarea class="form-control" id="remarques" name="remarques" rows="3"><?= e($_POST['remarques'] ?? '') ?></textarea>
    </div>

    <button type="submit" class="btn btn-primary mt-3">Enregistrer le prêt</button>

    </form>
  </main>

<?php require __DIR__ . '/inc/footer.php'; ?>