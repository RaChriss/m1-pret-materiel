<?php
function action_accueil(): void
{
    vue('accueil', [], 'Accueil');
}

function action_liste(): void
{
    $q = trim((string) filter_input(INPUT_GET, 'q'));

    $req = connecter()->prepare('SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference');
    $req->execute(['%' . $q . '%']);

    vue('liste', ['q' => $q, 'equipements' => $req->fetchAll()], 'Équipements');
}

function action_detail(int $id): void
{
    $req = connecter()->prepare('SELECT * FROM equipements WHERE id = ?');
    $req->execute([$id]);
    $equipement = $req->fetch();

    if ($equipement === false) {
        erreur(404, 'Aucun article ne correspond à cet identifiant.');
    }

    $req = connecter()->prepare('SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC, id DESC');
    $req->execute([$id]);

    vue(
        'detail',
        ['equipement' => $equipement, 'prets' => $req->fetchAll()],
        $equipement['reference'] . ' ' . $equipement['designation']
    );
}

function action_formulaire(): void
{
    afficher_formulaire([
        'nom_emprunteur' => '',
        'email'          => '',
        'equipement'     => (string) filter_input(INPUT_GET, 'equipement'),
        'date_sortie'    => '',
        'date_retour'    => '',
        'remarques'      => '',
    ]);
}

function action_enregistrer(): void
{
    $saisie = [];
    foreach (['nom_emprunteur', 'email', 'equipement', 'date_sortie', 'date_retour', 'remarques'] as $champ) {
        $saisie[$champ] = trim((string) filter_input(INPUT_POST, $champ));
    }

    $erreurs = validerPret(connecter(), $saisie);

    if ($erreurs === []) {
        if (preterEquipement(connecter(), $saisie)) {
            rediriger('/equipements/' . (int) $saisie['equipement']);
        }
        $erreurs[] = "Ce choix n'est plus disponible, prenez-en un autre.";
    }

    afficher_formulaire($saisie, $erreurs);
}

function action_retour(int $id): void
{
    $req = connecter()->prepare('SELECT * FROM prets WHERE id = ?');
    $req->execute([$id]);
    $pret = $req->fetch();

    if ($pret === false) {
        erreur(404, 'Aucun prêt ne correspond à cet identifiant.');
    }

    $fiche = '/equipements/' . $pret['equipement_id'];
    if ($pret['date_retour_effective'] !== null) {
        rediriger($fiche);
    }

    $dateRetour = trim((string) filter_input(INPUT_POST, 'date_retour'));
    if (!dateValide($dateRetour)) {
        erreur(422, 'La date de retour est obligatoire et doit être valide.');
    }
    if ($dateRetour < $pret['date_sortie']) {
        erreur(422, 'Le retour ne peut pas avoir lieu avant la sortie.');
    }
    if ($dateRetour > date('Y-m-d')) {
        erreur(422, 'La date de retour ne peut pas être dans le futur.');
    }

    rendrePret(connecter(), $pret, $dateRetour);
    rediriger($fiche);
}

// Utilisee par le GET et par le POST en erreur
function afficher_formulaire(array $saisie, array $erreurs = []): void
{
    $equipements = connecter()->query(
        "SELECT * FROM equipements WHERE etat = 'Disponible' ORDER BY reference"
    )->fetchAll();

    vue('formulaire', ['saisie' => $saisie, 'erreurs' => $erreurs, 'equipements' => $equipements], 'Nouveau prêt');
}
