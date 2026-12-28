<h1 class="mb-4">Équipements</h1>
<form class="row g-2 mb-3" action="<?= url('/equipements') ?>" method="get">
    <div class="col-auto">
        <label class="visually-hidden" for="q">Rechercher un article</label>
        <input class="form-control" type="search" id="q" name="q" placeholder="Rechercher un article" value="<?= e($q) ?>">
    </div>
    <div class="col-auto">
        <button class="btn btn-primary" type="submit">Rechercher</button>
    </div>
</form>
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
            <?php if ($equipements === []) { ?>
                <tr>
                    <td colspan="4">Aucun équipement</td>
                </tr>
            <?php } else { ?>
            <?php foreach ($equipements as $eq): ?>
                <tr>
                    <td><?= e($eq['reference']) ?></td>
                    <td><?= e($eq['designation']) ?></td>
                    <td><span class="badge rounded-pill <?= classe_etat($eq['etat']) ?>"><?= e($eq['etat']) ?></span></td>
                    <td><a class="btn btn-sm btn-outline-primary" href="<?= url('/equipements/' . (int) $eq['id']) ?>">Voir</a></td>
                </tr>
            <?php endforeach; }?>
        </tbody>
    </table>
</div>
