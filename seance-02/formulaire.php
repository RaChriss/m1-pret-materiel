<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$equipements = $pdo->query(
    "SELECT * FROM equipements WHERE etat = 'Disponible' ORDER BY reference"
)->fetchAll();

function validateForm()
{
    if (isset(
        $_POST['nom_emprunteur'],
        $_POST['email'],
        $_POST['equipement'],
        $_POST['date_sortie'],
        $_POST['date_retour'],
        $_POST['remarques']
    )) {

        return true;
    }

    return false;
};

function preterEquipement(
    $idEquipement,
    $emprunteur,
    $email,
    $dateSortie,
    $dateRetourPrevue,
    $remarques
) {

};

// Valeurs du formulaire : vides au premier affichage (GET)
$saisie = [
    'nom_emprunteur' => '',
    'email'          => '',
    'equipement'     => (string) filter_input(INPUT_GET, 'equipement'),
    'date_sortie'    => '',
    'date_retour'    => '',
    'remarques'      => '',
];

// Envoi du formulaire (POST) : on récupère ce qui a été saisi
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (array_keys($saisie) as $champ) {
        $saisie[$champ] = trim((string) filter_input(INPUT_POST, $champ));
    }
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nouveau prêt | Prêt de matériel</title>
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
                        <a class="nav-link" href="liste.php">Équipements</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active fw-semibold" aria-current="page" href="formulaire.php">Nouveau prêt</a>
                    </li>
                </ul>
                <button class="btn btn-sm btn-secondary ms-md-3" type="button" id="boutonTheme">Changer de theme</button>
            </div>
        </div>
    </nav>

    <main class="container my-4">
        <h1 class="mb-4">Nouveau prêt</h1>
        <form action="formulaire.php" method="post">
            <div class="mb-3">
                <label class="form-label" for="emprunteur">Nom de l'emprunteur</label>
                <input class="form-control" type="text" id="emprunteur" name="nom_emprunteur" value="<?= e($saisie['nom_emprunteur']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label" for="email">E-mail</label>
                <input class="form-control" type="email" id="email" name="email" value="<?= e($saisie['email']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label" for="equipement">Équipement</label>
                <select class="form-select" id="equipement" name="equipement" required>
                    <option value="">Choisir un equipement</option>
                    <?php foreach ($equipements as $eq): ?>
                        <option value="<?= (int) $eq['id'] ?>" <?= (string) $eq['id'] === $saisie['equipement'] ? 'selected' : '' ?>><?= e($eq['designation']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label" for="date_sortie">Date de sortie</label>
                    <input class="form-control" type="date" id="date_sortie" name="date_sortie" value="<?= e($saisie['date_sortie']) ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label" for="date_retour">Retour prévu</label>
                    <input class="form-control" type="date" id="date_retour" name="date_retour" value="<?= e($saisie['date_retour']) ?>" required>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label" for="remarques">Remarques</label>
                <textarea class="form-control" id="remarques" name="remarques" rows="3"><?= e($saisie['remarques']) ?></textarea>
            </div>
            <button class="btn btn-primary" type="submit">Enregistrer le prêt</button>
        </form>
    </main>

    <footer class="container border-top mt-5 py-3 text-center text-body-secondary small">
        <p class="mb-0">© 2026 ITUniversity</p>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>