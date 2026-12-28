<h2 class="mb-3"><?= e($titre) ?></h2>

<?php if (empty($prets)): ?>
    <div class="alert alert-success" role="alert">
        Aucun prêt en retard.
    </div>
<?php else: ?>
    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th scope="col">Équipement</th>
                            <th scope="col">Emprunteur</th>
                            <th scope="col">Sortie</th>
                            <th scope="col">Retour prévu</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($prets as $pret): ?>
                        <tr>
                            <td>
                                <?= e($pret['reference']) ?> — <?= e($pret['designation']) ?>
                            </td>
                            <td><?= e($pret['emprunteur']) ?></td>
                            <td><?= date('d/m/Y', strtotime($pret['date_sortie'])) ?></td>
                            <td class="text-danger">
                                <?= date('d/m/Y', strtotime($pret['date_retour_prevue'])) ?>
                            </td>
                            <td>
                                <a class="btn btn-sm btn-outline-primary"
                                   href="<?= e(url('/equipements/' . (int) $pret['equipement_id'])) ?>">
                                    Voir
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php endif; ?>