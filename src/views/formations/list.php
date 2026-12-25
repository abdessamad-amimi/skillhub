<?php
include_once __DIR__ . "/../layouts/header.php";
/** @var array $formations */
/** @var bool $isAdded */
/** @var bool $error */
?>

<div class="mb-5 flex flex-col items-start justify-between gap-3 sm:flex-row sm:items-center">
    <h1 class="text-2xl font-bold">Catalogue des formations</h1>
    <a href="index.php?action=create" class="btn btn-primary">+ Ajouter une formation</a>
</div>

<?php if ($isAdded === true) { ?>
    <div class="mb-5 rounded-xl bg-green-100 px-4 py-3 text-green-800" role="status">
        Formation ajoutée avec succès.
    </div>
<?php } ?>

<?php if ($error === true) { ?>
<div class="mb-5 rounded-xl bg-red-100 px-4 py-3 text-red-800" role="alert">
    Une erreur est survenue.
</div>
<?php } ?>

<?php if (count($formations) === 0) { ?>
<div class="rounded-xl border-2 border-dashed border-gray-300 bg-white px-4 py-10 text-center">
    <p class="mb-3 text-gray-500">Aucune formation dans le catalogue pour le moment.</p>
    <a href="create.php" class="btn btn-primary">Ajouter la première formation</a>
</div>
<?php } ?>

<section aria-label="Liste des formations"
    class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
    <?php foreach ($formations as $f): ?>
        <article class="flex flex-col overflow-hidden rounded-xl bg-white shadow">
            <img src="<?= htmlspecialchars($f->image) ?>"
                alt="<?= htmlspecialchars($f->description) ?>"
                class="h-40 w-full bg-gray-200 object-cover">

            <div class="flex-1 p-4">
                <div class="flex flex-wrap gap-1.5">
                    <span class="badge bg-indigo-100 text-indigo-800"><?= htmlspecialchars($f->categorie_name) ?></span>
                    <span class="badge bg-green-100 text-green-800"><?= htmlspecialchars($f->statut) ?></span>
                </div>

                <h2 class="mb-1 mt-3 text-lg font-bold"><?= htmlspecialchars($f->intitule) ?></h2>
                <p class="text-sm text-gray-500">Formateur : <?= htmlspecialchars($f->formateur_name) ?></p>

                <ul class="my-3 space-y-0.5 text-sm text-gray-500">
                    <li>Niveau : <?= htmlspecialchars($f->niveau) ?></li>
                    <li>Durée : <?= htmlspecialchars($f->duree) ?> h</li>
                    <li>Début : <?= htmlspecialchars($f->date_debut) ?></li>
                    <li>Places : <?= htmlspecialchars($f->nombre_places) ?></li>
                </ul>

                <p class="text-xl font-bold text-indigo-600"><?= htmlspecialchars($f->prix) ?> DH</p>
            </div>

            <div class="flex gap-2 border-t border-gray-100 px-4 py-3">
                <a href="edit.php?id=<?= htmlspecialchars($f->id) ?>" class="btn btn-light flex-1">Modifier</a>

                <form method="post" action="index.php?action=edit&id=<?= htmlspecialchars($f->id) ?>" class="flex flex-1"
                    onsubmit="return confirm('Voulez-vous vraiment supprimer cette formation ?');">
                    <input type="hidden" name="id" value="1">
                    <button type="submit" class="btn btn-danger w-full">Supprimer</button>
                </form>
            </div>
        </article>
    <?php endforeach; ?>

</section>

<?php
include_once __DIR__ . "/../layouts/footer.php";
?>