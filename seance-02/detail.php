<?php
require __DIR__ . '/inc/db.php';

function dateFr(string $date): string
{
    return date('d/m/Y', strtotime($date));
}

$pdo = connecter();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT); // false ou null si invalide

$req = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
$req->execute([(int) $id]);
$equipement = $req->fetch(); // false si aucune ligne

if ($equipement === false) {
    http_response_code(404);
    $titre = 'Page introuvable';
} else {
    $titre = $equipement['reference'] . ' ' . $equipement['designation'];
    $classEtat = match ($equipement['etat']) {
        'Disponible' => 'text-bg-success',
        'Prêté'      => 'text-bg-warning',
        default      => 'text-bg-danger',
    };

    // Le plus recent en premier
    $req = $pdo->prepare('SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC, id DESC');
    $req->execute([$equipement['id']]);
    $prets = $req->fetchAll();
}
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
                        <a class="nav-link active fw-semibold" aria-current="true" href="liste.php">Équipements</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="formulaire.php">Nouveau prêt</a>
                    </li>
                </ul>
                <button class="btn btn-sm btn-secondary ms-md-3" type="button" id="boutonTheme">Changer de theme</button>
            </div>
        </div>
    </nav>

    <main class="container my-4">
        <p><a href="liste.php">Retour à la liste</a></p>

        <?php if ($equipement === false): ?>
            <div class="alert alert-danger" role="alert">Aucun article ne correspond à cet identifiant.</div>
        <?php else: ?>
            <div class="card mb-4">
                <div class="card-body">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                        <h1 class="card-title h4 mb-0"><?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?></h1>
                        <span class="badge rounded-pill <?= $classEtat ?>"><?= e($equipement['etat']) ?></span>
                    </div>
                    <?php if ($equipement['etat'] === 'Disponible'): ?>
                        <a class="btn btn-primary" href="formulaire.php?equipement=<?= (int) $equipement['id'] ?>">Emprunter</a>
                    <?php endif; ?>
                </div>
            </div>

            <h2 class="h5">Historique des prêts</h2>
            <?php if ($prets === []): ?>
                <p>Aucun prêt pour le moment.</p>
            <?php else: ?>
                <ul>
                    <?php foreach ($prets as $pret): ?>
                        <li>
                            <?= e($pret['emprunteur']) ?> · <?= e(dateFr($pret['date_sortie'])) ?> → <?= e(dateFr($pret['date_retour_prevue'])) ?>
                            <?php if ($pret['date_retour_effective'] !== null): ?>
                                · rendu le <?= e(dateFr($pret['date_retour_effective'])) ?>
                            <?php else: ?>
                                · en cours
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        <?php endif; ?>
    </main>

    <footer class="container border-top mt-5 py-3 text-center text-body-secondary small">
        <p class="mb-0">© 2026 ITUniversity</p>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>