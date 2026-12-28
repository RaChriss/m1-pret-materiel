<p><a href="<?= url('/equipements') ?>">Retour à la liste</a></p>

<div class="card mb-4">
    <div class="card-body">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
            <h1 class="card-title h4 mb-0"><?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?></h1>
            <span class="badge rounded-pill <?= classe_etat($equipement['etat']) ?>"><?= e($equipement['etat']) ?></span>
        </div>
        <?php if ($equipement['etat'] === 'Disponible'): ?>
            <a class="btn btn-primary" href="<?= url('/prets/nouveau?equipement=' . (int) $equipement['id']) ?>">Emprunter</a>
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
                    <form class="d-inline ms-2" action="<?= url('/prets/' . (int) $pret['id'] . '/retour') ?>" method="post">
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
