<?php
$page_active = $page_active ?? '';
?>
<!DOCTYPE html>
<html lang="fr" data-bs-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
  <title><?= e($titre_page ?? 'Prêt de matériel') ?> | Prêt de matériel</title>
</head>
<body class="pt-5 d-flex flex-column min-vh-100 overflow-x-hidden">
  <header>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
      <div class="container">
        <a class="navbar-brand" href="index.php">Prêt de matériel</a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#navPrincipale"
                aria-controls="navPrincipale" aria-expanded="false"
                aria-label="Basculer la navigation">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navPrincipale">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item">
              <a class="nav-link <?= $page_active === 'accueil' ? 'active' : '' ?>" href="index.php">Accueil</a>
            </li>
            <li class="nav-item">
              <a class="nav-link <?= $page_active === 'equipements' ? 'active' : '' ?>" href="list.php">Équipements</a>
            </li>
            <li class="nav-item">
              <a class="nav-link <?= $page_active === 'pret' ? 'active' : '' ?>" href="form.php">Nouveau prêt</a>
            </li>
          </ul>
          <button id="btnTheme" type="button"
                  class="btn btn-outline-light btn-sm ms-lg-3 mt-2 mt-lg-0"
                  aria-label="Basculer le thème">
            🌙
          </button>
        </div>
      </div>
    </nav>
  </header>