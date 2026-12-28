<h2 class="mb-4"><?= e($titre) ?></h2>

<?php if (!empty($erreurs)): ?>
    <div class="alert alert-danger" role="alert">
        <ul class="mb-0">
            <?php foreach ($erreurs as $err): ?>
                <li><?= e($err) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form action="<?= e(url('/prets/nouveau')) ?>" method="post">

    <div class="mb-3">
        <label class="form-label" for="emprunteur">Nom de l'emprunteur</label>
        <input class="form-control" type="text" id="emprunteur" name="emprunteur" required
               value="<?= e($ancien['emprunteur'] ?? '') ?>">
    </div>

    <div class="mb-3">
        <label class="form-label" for="email">E-mail</label>
        <input class="form-control" type="email" id="email" name="email" required
               value="<?= e($ancien['email'] ?? '') ?>">
    </div>

    <div class="mb-3">
        <label class="form-label" for="equipement_id">Équipement</label>
        <select class="form-select" id="equipement_id" name="equipement_id" required>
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
                   value="<?= e($ancien['date_sortie'] ?? '') ?>">
        </div>
        <div class="col-md-6">
            <label class="form-label" for="date_retour">Retour prévu</label>
            <input class="form-control" type="date" id="date_retour" name="date_retour" required
                   value="<?= e($ancien['date_retour'] ?? '') ?>">
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label" for="remarques">Remarques</label>
        <textarea class="form-control" id="remarques" name="remarques" rows="3"><?= e($ancien['remarques'] ?? '') ?></textarea>
    </div>

    <button type="submit" class="btn btn-primary mt-3">Enregistrer le prêt</button>

</form>