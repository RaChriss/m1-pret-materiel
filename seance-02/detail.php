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

$pageActive = 'liste'; 
require __DIR__ . '/inc/header.php';
?>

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
                                <form class="d-inline ms-2" action="retour.php" method="post">
                                    <input type="hidden" name="pret" value="<?= (int) $pret['id'] ?>">
                                    <label class="visually-hidden" for="date_retour_<?= (int) $pret['id'] ?>">Date de retour effective</label>
                                    <input class="form-control form-control-sm d-inline-block w-auto" type="date" id="date_retour_<?= (int) $pret['id'] ?>" name="date_retour"
                                        value="<?= date('Y-m-d') ?>" min="<?= e($pret['date_sortie']) ?>" max="<?= date('Y-m-d') ?>" required>
                                    <button class="btn btn-sm btn-outline-success" type="submit">Enregistrer le retour</button>
                                </form>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        <?php endif; ?>
    </main>

<?php require __DIR__ . '/inc/footer.php'; ?>
