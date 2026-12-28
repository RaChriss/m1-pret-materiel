<?php
$chemin = chemin_courant();
$menu = [
    ['/equipements',   'Équipements',  str_starts_with($chemin, '/equipements')],
    ['/prets/nouveau', 'Nouveau prêt', $chemin === '/prets/nouveau'],
];
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titre) ?> | <?= e(NOM_APPLICATION) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= url('/css/style.css') ?>" rel="stylesheet">
    <script src="<?= url('/js/theme.js') ?>"></script>
</head>

<body>
    <nav class="navbar navbar-expand-md bg-body-tertiary border-bottom">
        <div class="container">
            <a class="navbar-brand" href="<?= url('/') ?>"><?= e(NOM_APPLICATION) ?></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipal"
                aria-controls="menuPrincipal" aria-expanded="false" aria-label="Afficher ou masquer le menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="menuPrincipal">
                <ul class="navbar-nav ms-auto">
                    <?php foreach ($menu as [$adresse, $libelle, $actif]): ?>
                        <li class="nav-item">
                            <a class="nav-link<?= $actif ? ' active fw-semibold' : '' ?>"<?= $actif ? ' aria-current="page"' : '' ?> href="<?= url($adresse) ?>"><?= e($libelle) ?></a>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <button class="btn btn-sm btn-secondary ms-md-3" type="button" id="boutonTheme">Changer de theme</button>
            </div>
        </div>
    </nav>

    <main class="container my-4">
        <?= $contenu ?>
    </main>

    <footer class="container border-top mt-5 py-3 text-center text-body-secondary small">
        <p class="mb-0">© 2026 ITUniversity</p>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
