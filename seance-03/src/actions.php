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
    echo 'action_formulaire';
}

function action_enregistrer(): void
{
    echo 'action_enregistrer';
}

function action_retour(int $id): void
{
    echo 'action_retour ' . $id;
}