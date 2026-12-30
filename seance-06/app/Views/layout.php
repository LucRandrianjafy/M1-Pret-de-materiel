<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titre ?? NOM_APPLICATION) ?></title>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="/"><?= e(NOM_APPLICATION) ?></a>
        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#nav"
                aria-controls="nav" aria-expanded="false" aria-label="Menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link <?= ($page_active ?? '') === 'equipements' ? 'active' : '' ?>"
                       href="/equipements">Équipements</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($page_active ?? '') === 'prets' ? 'active' : '' ?>"
                       href="/prets/nouveau">Nouveau prêt</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= str_starts_with($chemin ?? '', '/prets/retards') ? 'active' : '' ?>"
                    href="/prets/retards">Retards</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<main class="container my-4 flex-grow-1">

    <?php $flash = $_SESSION['flash'] ?? null; unset($_SESSION['flash']); ?>
    <?php if ($flash !== null): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= e($flash) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
        </div>
    <?php endif; ?>

    <?= $contenu ?>
</main>

<footer class="bg-light py-3 mt-auto">
    <div class="container text-center text-body-secondary">
        <?= e(NOM_APPLICATION) ?> — <?= date('Y') ?>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>