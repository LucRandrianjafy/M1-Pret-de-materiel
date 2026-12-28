<h2 class="mb-3"><?= e($titre) ?></h2>

<form class="row g-2 mb-3" method="get" action="/equipements">
  <div class="col-auto">
    <input class="form-control" type="search" name="q" id="q"
          value="<?= e($q) ?>" placeholder="Rechercher une désignation">
  </div>
  <div class="col-auto">
    <select class="form-select" name="etat" id="etat">
      <option value="">Tous les états</option>
      <option value="Disponible" <?= $etat === 'Disponible' ? 'selected' : '' ?>>Disponible</option>
      <option value="Prêté"      <?= $etat === 'Prêté'      ? 'selected' : '' ?>>Prêté</option>
      <option value="En panne"   <?= $etat === 'En panne'   ? 'selected' : '' ?>>En panne</option>
    </select>
  </div>
  <div class="col-auto">
    <button class="btn btn-primary" type="submit">Rechercher</button>
  </div>
</form>
<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                <th scope="col">Référence</th>
                <th scope="col">Désignation</th>
                <th scope="col">État</th>
                <th scope="col">Action</th>
                </tr>
            </thead>
            <tbody>
              <?php if (empty($equipements)): ?>
                <tr>
                  <td colspan="4" class="text-center text-body-secondary py-4">
                    Aucun équipement
                  </td>
                </tr>
              <?php else: ?>
                <?php foreach ($equipements as $eq): ?>
                  <tr>
                    <td><?= e($eq['reference']) ?></td>
                    <td><?= e($eq['designation']) ?></td>
                    <td>
                      <span class="badge <?= classe_etat($eq['etat']) ?>">
                        <?= e($eq['etat']) ?>
                      </span>
                    </td>
                    <td>
                      <a class="btn btn-sm btn-outline-primary"
                         href="/equipements/<?= (int) $eq['id'] ?>">Voir</a>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
            </table>
        </div>
    </div>
</div>