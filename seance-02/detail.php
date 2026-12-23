<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$id = (int) ($_GET['id'] ?? 0);

$stmt = $pdo->prepare(
    "SELECT id, reference, designation, etat
     FROM equipements
     WHERE id = :id"
);
$stmt->execute([':id' => $id]);
$equipement = $stmt->fetch(PDO::FETCH_ASSOC);

$erreur_404 = false;
if (!$equipement) {
    http_response_code(404);
    $erreur_404 = true;
}

$prets = [];
if (!$erreur_404) {
    $stmt = $pdo->prepare(
        "SELECT emprunteur, date_sortie, date_retour_prevue, date_retour_effective
         FROM prets
         WHERE equipement_id = :id
         ORDER BY date_sortie DESC"
    );
    $stmt->execute([':id' => $id]);
    $prets = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

$titre_page  = $erreur_404 ? 'Équipement introuvable' : $equipement['reference'];
$page_active = 'equipements';
require __DIR__ . '/inc/header.php';
?>

  <main class="container my-4 flex-grow-1">

    <a class="btn btn-link ps-0 mb-3" href="list.php">← Retour à la liste</a>
    <?php if ($erreur_404): ?>
      <div class="alert alert-warning" role="alert">
        Équipement introuvable. L'identifiant fourni n'existe pas.
      </div>
    <?php else: ?>

    <section aria-labelledby="titre-equipement">
      <article class="card shadow-sm mb-4">
        <div class="card-body">
          <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
            <h1 id="titre-equipement" class="h4 mb-0">
              <span class="text-muted"><?= e($equipement['reference']) ?></span>
              · <?= e($equipement['designation']) ?>
            </h1>
            <?php
              $etat = $equipement['etat'];
              $classe = match ($etat) {
                  'Disponible' => 'bg-success',
                  'Prêté'      => 'bg-warning text-dark',
                  'En panne'   => 'bg-danger',
                  default      => 'bg-secondary',
              };
            ?>
            <span class="badge <?= $classe ?>"><?= e($etat) ?></span>
          </div>

          <p class="text-muted mb-3">
            Référence : <?= e($equipement['reference']) ?> · État : <?= e($equipement['etat']) ?>
          </p>

          <?php if ($equipement['etat'] === 'Disponible'): ?>
            <a class="btn btn-primary" href="form.php?equipement=<?= (int) $equipement['id'] ?>">Emprunter</a>
          <?php endif; ?>
        </div>
      </article>
    </section>

    <section aria-labelledby="titre-historique">
      <h2 id="titre-historique" class="h5 mb-3">Historique des prêts</h2>

      <div class="card shadow-sm">
        <div class="card-body p-0">
          <ul class="list-group list-group-flush">
            <?php if (empty($prets)): ?>
              <li class="list-group-item text-muted text-center py-3">
                Aucun prêt enregistré pour cet équipement.
              </li>
            <?php else: ?>
              <?php foreach ($prets as $pret): ?>
                <?php
                  $sortie = date('d/m', strtotime($pret['date_sortie']));
                  $retour = $pret['date_retour_effective'] ?? $pret['date_retour_prevue'];
                  $date_retour = date('d/m', strtotime($retour));
                  $effectif = $pret['date_retour_effective'] !== null;
                ?>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                  <span><?= e($pret['emprunteur']) ?></span>
                  <span class="text-muted">
                    <?= $sortie ?> → <?= $date_retour ?>
                    <?php if ($effectif): ?>
                      <span class="badge bg-success ms-1">rendu</span>
                    <?php else: ?>
                      <span class="badge bg-secondary ms-1">prévu</span>
                    <?php endif; ?>
                  </span>
                </li>
              <?php endforeach; ?>
            <?php endif; ?>
          </ul>
        </div>
      </div>
    </section>
    <?php endif; ?>
  </main>

<?php require __DIR__ . '/inc/footer.php'; ?>