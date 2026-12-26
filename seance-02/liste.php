<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Équipements | Prêt de matériel</title>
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
                        <a class="nav-link active fw-semibold" aria-current="page" href="liste.php">Équipements</a>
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
        <h1 class="mb-4">Équipements</h1>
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
                    <tr>
                        <td>VP-001</td>
                        <td>Vidéoprojecteur</td>
                        <td><span class="badge rounded-pill text-bg-success">Disponible</span></td>
                        <td><a class="btn btn-sm btn-outline-primary" href="detail.php">Voir</a></td>
                    </tr>

                    <tr>
                        <td>VP-002</td>
                        <td>Moniteur</td>
                        <td><span class="badge rounded-pill text-bg-warning">Prêté</span></td>
                        <td><a class="btn btn-sm btn-outline-primary" href="detail.php">Voir</a></td>
                    </tr>

                    <tr>
                        <td>VP-003</td>
                        <td>Ecouteur</td>
                        <td><span class="badge rounded-pill text-bg-danger">En panne</span></td>
                        <td><a class="btn btn-sm btn-outline-primary" href="detail.php">Voir</a></td>
                    </tr>

                    <tr>
                        <td>VP-004</td>
                        <td>Cable HDMI</td>
                        <td><span class="badge rounded-pill text-bg-warning">Prêté</span></td>
                        <td><a class="btn btn-sm btn-outline-primary" href="detail.php">Voir</a></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </main>

    <footer class="container border-top mt-5 py-3 text-center text-body-secondary small">
        <p class="mb-0">© 2026 ITUniversity</p>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
