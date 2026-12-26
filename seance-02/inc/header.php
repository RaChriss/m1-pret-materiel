<?php

?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titre) ?> | Prêt de matériel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <script src="js/theme.js"></script>
</head>

<body>
    <nav class="navbar navbar-expand-md bg-body-tertiary border-bottom">
        <div class="container">
            <a class="navbar-brand" href="index.php">Prêt de matériel</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipal"
                aria-controls="menuPrincipal" aria-expanded="false" aria-label="Afficher ou masquer le menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="menuPrincipal">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link<?= $pageActive === 'liste' ? ' active fw-semibold' : '' ?>"<?= $pageActive === 'liste' ? ' aria-current="page"' : '' ?> href="liste.php">Équipements</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link<?= $pageActive === 'formulaire' ? ' active fw-semibold' : '' ?>"<?= $pageActive === 'formulaire' ? ' aria-current="page"' : '' ?> href="formulaire.php">Nouveau prêt</a>
                    </li>
                </ul>
                <button class="btn btn-sm btn-secondary ms-md-3" type="button" id="boutonTheme">Changer de theme</button>
            </div>
        </div>
    </nav>
