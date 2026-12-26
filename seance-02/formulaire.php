<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();

function dateValide(string $texte): bool
{
    $date = DateTime::createFromFormat('!Y-m-d', $texte);
    return $date !== false && $date->format('Y-m-d') === $texte;
}

// Renvoie la liste des erreurs (tableau vide si tout est valide)
function validerPret(PDO $pdo, array $saisie): array
{
    $erreurs = [];

    if ($saisie['nom_emprunteur'] === '') {
        $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
    }
    if (filter_var($saisie['email'], FILTER_VALIDATE_EMAIL) === false) {
        $erreurs[] = "L'adresse e-mail n'est pas valide.";
    }

    $sortieValide = dateValide($saisie['date_sortie']);
    $retourValide = dateValide($saisie['date_retour']);
    if (!$sortieValide) {
        $erreurs[] = 'La date de sortie est obligatoire et doit être valide.';
    }
    if (!$retourValide) {
        $erreurs[] = 'La date de retour est obligatoire et doit être valide.';
    }
    if ($sortieValide && $retourValide && $saisie['date_retour'] < $saisie['date_sortie']) {
        $erreurs[] = 'Le retour ne peut pas avoir lieu avant la sortie.';
    }

    $req = $pdo->prepare("SELECT COUNT(*) FROM equipements WHERE id = ? AND etat = 'Disponible'");
    $req->execute([(int) $saisie['equipement']]);
    if ((int) $req->fetchColumn() === 0) {
        $erreurs[] = 'Choisissez un article disponible dans la liste.';
    }

    return $erreurs;
}

// Change l'etat et ajoute le prêt : les deux, ou rien du tout
// Renvoie false si l'equipement n'est plus disponible
function preterEquipement(PDO $pdo, array $saisie): bool
{
    $pdo->beginTransaction();
    try {
        $maj = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ? AND etat = 'Disponible'");
        $maj->execute([(int) $saisie['equipement']]);
        if ($maj->rowCount() !== 1) {
            $pdo->rollBack();
            return false;
        }

        $ajout = $pdo->prepare(
            'INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $ajout->execute([
            (int) $saisie['equipement'],
            $saisie['nom_emprunteur'],
            $saisie['email'],
            $saisie['date_sortie'],
            $saisie['date_retour'],
            $saisie['remarques'] !== '' ? $saisie['remarques'] : null,
        ]);

        $pdo->commit();
        return true;
    } catch (Throwable $ex) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $ex;
    }
}

// Valeurs du formulaire : vides au premier affichage (GET)
$saisie = [
    'nom_emprunteur' => '',
    'email'          => '',
    'equipement'     => (string) filter_input(INPUT_GET, 'equipement'),
    'date_sortie'    => '',
    'date_retour'    => '',
    'remarques'      => '',
];
$erreurs = [];

// Envoi du formulaire (POST) : on lit la saisie, puis on la valide
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (array_keys($saisie) as $champ) {
        $saisie[$champ] = trim((string) filter_input(INPUT_POST, $champ));
    }

    $erreurs = validerPret($pdo, $saisie);

    if ($erreurs === []) {
        if (preterEquipement($pdo, $saisie)) {
            header('Location: detail.php?id=' . (int) $saisie['equipement']);
            exit;
        }
        $erreurs[] = "Ce choix n'est plus disponible, prenez-en un autre.";
    }
}

// Lue en dernier pour que la liste soit à jour
$equipements = $pdo->query(
    "SELECT * FROM equipements WHERE etat = 'Disponible' ORDER BY reference"
)->fetchAll();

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
        <?php if ($erreurs !== []): ?>
            <div class="alert alert-danger" role="alert">
                <ul class="mb-0">
                    <?php foreach ($erreurs as $erreur): ?>
                        <li><?= e($erreur) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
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