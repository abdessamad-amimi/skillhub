<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<main class="max-w-3xl mx-auto px-6 py-10">

    <div class="mb-8">
        <a href="index.php?page=categories"
           class="text-sm text-gray-500 hover:text-indigo-600">
            ← Retour aux catégories
        </a>

        <h1 class="text-3xl font-bold text-gray-800 mt-4">
            Ajouter une catégorie
        </h1>

        <p class="text-gray-500 mt-2">
            Créez une nouvelle catégorie pour organiser vos formations.
        </p>
    </div>

    <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6">

        <?php if (!empty($errors)): ?>
            <div class="bg-red-50 border border-red-200 text-red-700 rounded-lg p-4 mb-6">
                <ul class="list-disc list-inside space-y-1">
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="index.php?page=categories&action=store"
              method="POST"
              class="space-y-6">

            <div>
                <label for="nom" class="block text-sm font-medium text-gray-700 mb-2">
                    Nom de la catégorie
                </label>

                <input
                    type="text"
                    id="nom"
                    name="nom"
                    value="<?= htmlspecialchars($old['nom'] ?? '') ?>"
                    placeholder="Ex : Développement Web"
                    required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                >

                <p class="text-xs text-gray-500 mt-2">
                    Le nom doit contenir au moins 3 caractères.
                </p>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                <a href="index.php?page=categories"
                   class="px-5 py-3 rounded-lg border border-gray-300 text-gray-600 hover:bg-gray-50 transition">
                    Annuler
                </a>

                <button type="submit"
                        class="px-5 py-3 rounded-lg bg-indigo-600 text-white font-medium hover:bg-indigo-700 transition">
                    Ajouter la catégorie
                </button>
            </div>

        </form>
    </div>

</main>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>