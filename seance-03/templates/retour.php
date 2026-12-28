<?php
require __DIR__ . '/inc/db.php';

// Rend l'article disponible et note la date de retour : les deux, ou rien du tout
function rendrePret(PDO $pdo, array $pret, string $dateRetour): void
{
    $pdo->beginTransaction();
    try {
        // IS NULL : un double envoi ne change pas la date
        $maj = $pdo->prepare(
            'UPDATE prets SET date_retour_effective = ? WHERE id = ? AND date_retour_effective IS NULL'
        );
        $maj->execute([$dateRetour, $pret['id']]);

        if ($maj->rowCount() === 1) {
            // Un article en panne reste en panne
            $etat = $pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = ? AND etat = 'Prêté'");
            $etat->execute([$pret['equipement_id']]);
        }

        $pdo->commit();
    } catch (Throwable $ex) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $ex;
    }
}

$lien = 'liste.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    $message = 'Cette action passe seulement par le bouton de la fiche.';
} else {
    $pdo = connecter();
    $id = filter_input(INPUT_POST, 'pret', FILTER_VALIDATE_INT);
    $dateRetour = trim((string) filter_input(INPUT_POST, 'date_retour'));

    $req = $pdo->prepare('SELECT id, equipement_id, date_sortie FROM prets WHERE id = ?');
    $req->execute([(int) $id]);
    $pret = $req->fetch();

    if ($pret === false) {
        http_response_code(404);
        $message = 'Aucun prêt ne correspond à cet identifiant.';
    } else {
        $lien = 'detail.php?id=' . (int) $pret['equipement_id'];

        if (!dateValide($dateRetour)) {
            $message = 'La date de retour est obligatoire et doit être valide.';
        } elseif ($dateRetour < $pret['date_sortie']) {
            $message = 'Le retour ne peut pas avoir lieu avant la sortie.';
        } elseif ($dateRetour > date('Y-m-d')) {
            $message = 'La date de retour ne peut pas être dans le futur.';
        } else {
            rendrePret($pdo, $pret, $dateRetour);
            header('Location: ' . $lien);
            exit;
        }
        http_response_code(422); // saisie refusee
    }
}

// On arrive ici seulement en cas d'erreur
$titre = 'Retour impossible';
$pageActive = 'liste';
require __DIR__ . '/inc/header.php';
?>

    <main class="container my-4">
        <p><a href="<?= e($lien) ?>">Revenir à la page d'avant</a></p>
        <div class="alert alert-danger" role="alert"><?= e($message) ?></div>
    </main>

<?php require __DIR__ . '/inc/footer.php'; ?>
