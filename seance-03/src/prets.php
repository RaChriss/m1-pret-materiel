<?php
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
