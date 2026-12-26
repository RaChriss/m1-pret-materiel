<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$q = trim((string) filter_input(INPUT_GET, 'q'));

// VULNERABLE, pour l'experience A : valeur collee dans le SQL
$sql = "SELECT * FROM equipements WHERE designation LIKE '%" . $q . "%' ORDER BY reference";
$equipements = $pdo->query($sql)->fetchAll();

$titre = 'Équipements';
$pageActive = 'liste';
require __DIR__ . '/inc/header.php';
?>

    <main class="container my-4">
        <h1 class="mb-4">Équipements</h1>
        <form class="row g-2 mb-3" action="liste.php" method="get">
            <div class="col-auto">
                <label class="visually-hidden" for="q">Rechercher un article</label>
                <input class="form-control" type="search" id="q" name="q" placeholder="Rechercher un article" value="<?= e($q) ?>">
            </div>
            <div class="col-auto">
                <button class="btn btn-primary" type="submit">Rechercher</button>
            </div>
        </form>
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead>
                    <tr>
                        <th scope="col">Référence</th>
                        <th scope="col">Désignation</th>
                        <th scope="col">État</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($equipements === []) { ?>
                        <tr>
                            <td colspan="4">Aucun équipement</td>
                        </tr>
                    <?php } else { ?>
                    <?php foreach ($equipements as $eq): 
                            if ( $eq['etat'] == 'Disponible') {
                                $classEtat = "badge rounded-pill text-bg-success";
                            } elseif ($eq['etat'] == 'Prêté') {
                                $classEtat = "badge rounded-pill text-bg-warning";
                            } else {
                                $classEtat = "badge rounded-pill text-bg-danger";
                            } ?>
                        <tr>
                            <td><?= e($eq['reference']) ?></td>
                            <td><?= e($eq['designation']) ?></td>
                            <td><span class="<?= $classEtat ?>"><?= e($eq['etat']) ?></span></td>
                            <td><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a></td>
                        </tr>
                    <?php endforeach; }?>
                </tbody>
            </table>
        </div>
    </main>

<?php require __DIR__ . '/inc/footer.php'; ?>
