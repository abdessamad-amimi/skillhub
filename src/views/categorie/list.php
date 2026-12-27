<?php
require_once __DIR__ . '/../layouts/header.php';
/** @var array $categories */
/** @var bool $isAdded */
?>

<main class="max-w-7xl mx-auto px-6 py-10">

    <!-- Page heading -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Gestion des catégories</h1>
            <p class="text-gray-500 mt-2">Consultez et gérez les catégories de formations.</p>
        </div>

        <a href="index.php?action=create&page=categories"
            class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-3 rounded-lg font-medium transition">
            + Ajouter une catégorie
        </a>
    </div>
    <?php if ($isAdded === true) { ?>
        <div class="mb-5 rounded-xl bg-green-100 px-4 py-3 text-green-800" role="status">
            Categorie ajoutée avec succès.
        </div>
    <?php }
    $isAdded = false; ?>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">

        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4 text-sm font-semibold text-gray-600">ID</th>
                        <th class="px-6 py-4 text-sm font-semibold text-gray-600">Nom</th>
                        <th class="px-6 py-4 text-sm font-semibold text-gray-600">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    <?php if (empty($categories)): ?>
                        <tr>
                            <td colspan="3" class="px-6 py-10 text-center text-gray-500">
                                Aucune catégorie trouvée.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($categories as $categorie): ?>
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 text-sm text-gray-500">
                                    <?= htmlspecialchars($categorie->id) ?>
                                </td>

                                <td class="px-6 py-4 text-sm font-medium text-gray-800">
                                    <?= htmlspecialchars($categorie->nom) ?>
                                </td>

                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <a href="index.php?page=categories&action=edit&id=<?= $categorie->id ?>"
                                            class="text-blue-600 hover:text-blue-800 font-medium text-sm">
                                            Modifier
                                        </a>

                                        <form action="index.php?page=categories&action=delete&id=<?= $categorie->id ?>"
                                            method="POST"
                                            onsubmit="return confirm('Voulez-vous vraiment supprimer cette catégorie ?')">
                                            <button type="submit"
                                                class="text-red-600 hover:text-red-800 font-medium text-sm">
                                                Supprimer
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>

    <p class="text-sm text-gray-500 mt-4">
        Total : <?= count($categories) ?> catégorie(s)
    </p>

</main>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>