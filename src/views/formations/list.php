<?php
include_once __DIR__ . "/../layouts/header.php";
/** @var array $formations */
/** @var array $categories */
/** @var bool $isAdded */
/** @var bool $totalFormations */
/** @var bool $totalPlaces */
/** @var bool $formationsDisponibles */
/** @var bool $prixMoyen */

?>

<div class="mb-5 flex flex-col items-start justify-between gap-3 sm:flex-row sm:items-center">
    <h1 class="text-2xl font-bold">Catalogue des formations</h1>
    <a href="index.php?action=create" class="btn btn-primary">+ Ajouter une formation</a>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-8">

    <!-- Total formations -->
    <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
        <p class="text-sm text-gray-500">Nombre total de formations</p>
        <h2 class="text-3xl font-bold text-gray-800 mt-3">
            <?= $totalFormations ?? "-" ?>
        </h2>
        <p class="text-xs text-gray-400 mt-2">Formations enregistrées</p>
    </div>

    <!-- Available formations -->
    <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
        <p class="text-sm text-gray-500">Formations disponibles</p>
        <h2 class="text-3xl font-bold text-green-600 mt-3">
            <?= $formationsDisponibles ?? "-" ?>
        </h2>
        <p class="text-xs text-gray-400 mt-2">Prêtes à être réservées</p>
    </div>

    <!-- Average price -->
    <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
        <p class="text-sm text-gray-500">Prix moyen</p>
        <h2 class="text-3xl font-bold text-gray-800 mt-3">
            <?= ($prixMoyen ?? null) ? number_format($prixMoyen, 2, ',', ' ') : "-" ?> DH
        </h2>
        <p class="text-xs text-gray-400 mt-2">Prix moyen par formation</p>
    </div>

    <!-- Total places -->
    <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
        <p class="text-sm text-gray-500">Nombre total de places</p>
        <h2 class="text-3xl font-bold text-indigo-600 mt-3">
            <?= $totalPlaces ?? "-" ?>
        </h2>
        <p class="text-xs text-gray-400 mt-2">Capacité totale des formations</p>
    </div>

</div>

<?php if ($isAdded === true) { ?>
    <div class="mb-5 rounded-xl bg-green-100 px-4 py-3 text-green-800" role="status">
        Formation ajoutée avec succès.
    </div>
<?php }
$isAdded = false; ?>

<div class="bg-white border border-gray-200 rounded-xl shadow-sm p-5 mb-8">

    <div class="flex items-center gap-2 mb-5">
        <h2 class="text-lg font-semibold text-gray-800">
            Rechercher et filtrer
        </h2>
    </div>

    <form action="index.php" method="GET" class="space-y-5">

        <input type="hidden" name="page" value="formations">

        <!-- Search -->
        <div>
            <label for="search" class="block text-sm font-medium text-gray-700 mb-2">
                Rechercher par intitulé
            </label>

            <input
                type="text"
                id="search"
                name="search"
                value="<?= htmlspecialchars($_GET['search'] ?? '') ?>"
                placeholder="Ex : Développement Web..."
                class="w-full px-4 py-3 border border-gray-300 rounded-lg outline-none focus:ring-2 focus:ring-indigo-500"
            >
        </div>

        <!-- Filters -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

            <div>
                <label for="categorie" class="block text-sm font-medium text-gray-700 mb-2">
                    Catégorie
                </label>

                <select id="categorie" name="categorie"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="">Toutes les catégories</option>
                    <?php foreach ($categories as $categorie): ?>
                        <option value="<?= $categorie->id ?>"
                            <?= ($_GET['categorie'] ?? '') == $categorie->id ? 'selected' : '' ?>>
                            <?= htmlspecialchars($categorie->nom) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label for="niveau" class="block text-sm font-medium text-gray-700 mb-2">
                    Niveau
                </label>

                <select id="niveau" name="niveau"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="">Tous les niveaux</option>
                    <option value="Débutant" <?= ($_GET['niveau'] ?? '') === 'Débutant' ? 'selected' : '' ?>>Débutant</option>
                    <option value="Intermédiaire" <?= ($_GET['niveau'] ?? '') === 'Intermédiaire' ? 'selected' : '' ?>>Intermédiaire</option>
                    <option value="Avancé" <?= ($_GET['niveau'] ?? '') === 'Avancé' ? 'selected' : '' ?>>Avancé</option>
                </select>
            </div>

            <div>
                <label for="statut" class="block text-sm font-medium text-gray-700 mb-2">
                    Statut
                </label>

                <select id="statut" name="statut"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="">Tous les statuts</option>
                    <option value="Disponible" <?= ($_GET['statut'] ?? '') === 'Disponible' ? 'selected' : '' ?>>Disponible</option>
                    <option value="Complet" <?= ($_GET['statut'] ?? '') === 'Complet' ? 'selected' : '' ?>>Complet</option>
                    <option value="Annulé" <?= ($_GET['statut'] ?? '') === 'Annulé' ? 'selected' : '' ?>>Annulé</option>
                </select>
            </div>

        </div>

        <!-- Sorting -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

            <div>
                <label for="sort" class="block text-sm font-medium text-gray-700 mb-2">
                    Trier par
                </label>

                <select id="sort" name="sort"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="">Aucun tri</option>
                    <option value="prix" <?= ($_GET['sort'] ?? '') === 'prix' ? 'selected' : '' ?>>Prix</option>
                    <option value="duree" <?= ($_GET['sort'] ?? '') === 'duree' ? 'selected' : '' ?>>Durée</option>
                    <option value="date_debut" <?= ($_GET['sort'] ?? '') === 'date_debut' ? 'selected' : '' ?>>Date de début</option>
                </select>
            </div>

            <div>
                <label for="order" class="block text-sm font-medium text-gray-700 mb-2">
                    Ordre
                </label>

                <select id="order" name="order"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="ASC" <?= ($_GET['order'] ?? '') === 'ASC' ? 'selected' : '' ?>>Croissant</option>
                    <option value="DESC" <?= ($_GET['order'] ?? 'DESC') === 'DESC' ? 'selected' : '' ?>>Décroissant</option>
                </select>
            </div>

        </div>

        <!-- Buttons -->
        <div class="flex flex-wrap justify-end gap-3 pt-4 border-t border-gray-100">

            <a href="index.php?page=formations"
               class="px-5 py-3 rounded-lg border border-gray-300 text-gray-600 hover:bg-gray-50 transition">
                Réinitialiser
            </a>

            <button type="submit"
                    class="px-6 py-3 rounded-lg bg-indigo-600 text-white font-medium hover:bg-indigo-700 transition">
                Rechercher
            </button>

        </div>

    </form>
</div>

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
                <a href="index.php?action=edit&id=<?= htmlspecialchars($f->id) ?>" class="btn btn-light flex-1">Modifier</a>

                <form method="post" action="index.php?page=formateurs&action=delete&id=<?= htmlspecialchars($f->id) ?>" class="flex flex-1"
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