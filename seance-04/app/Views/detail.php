<a class="btn btn-link ps-0 mb-3" href="<?= e(url('/equipements')) ?>">← Retour à la liste</a>

<section aria-labelledby="titre-equipement">
  <article class="card shadow-sm mb-4">
    <div class="card-body">
      <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
        <h1 id="titre-equipement" class="h4 mb-0">
          <span class="text-muted"><?= e($equipement['reference']) ?></span>
          · <?= e($equipement['designation']) ?>
        </h1>
        <span class="badge <?= classe_etat($equipement['etat']) ?>">
          <?= e($equipement['etat']) ?>
        </span>
      </div>

      <p class="text-muted mb-3">
        Référence : <?= e($equipement['reference']) ?> · État : <?= e($equipement['etat']) ?>
      </p>

      <?php if ($equipement['etat'] === 'Disponible'): ?>
        <a class="btn btn-primary"
          href="<?= e(url('/prets/nouveau') . '?equipement=' . (int) $equipement['id']) ?>">
          Emprunter
        </a>
      <?php endif; ?>
      <?php if ($equipement['etat'] === 'Prêté'): ?>
        <form method="post"
              action="<?= e(url('/prets/' . (int) $equipement['id'] . '/retour')) ?>">
            <button class="btn btn-success" type="submit">Marquer comme retourné</button>
        </form>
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