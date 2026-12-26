<?php
require __DIR__ . '/inc/db.php'; 

$titre = 'Accueil';
$pageActive = '';
require __DIR__ . '/inc/header.php';
?>

    <main class="container my-4">
        <h1 class="mb-4">Prêt de matériel</h1>
        <p>Consultez les articles et enregistrez un prêt.</p>
        <a class="btn btn-primary" href="liste.php">Voir la liste</a>
        <a class="btn btn-outline-primary" href="formulaire.php">Nouveau prêt</a>
    </main>

<?php require __DIR__ . '/inc/footer.php'; ?>
