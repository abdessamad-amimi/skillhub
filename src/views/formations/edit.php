<?php
    include_once __DIR__ . "/../layouts/header.php";
?>

<div class="mb-5 flex flex-col items-start justify-between gap-3 sm:flex-row sm:items-center">
    <h1 class="text-2xl font-bold">Modifier la formation</h1>
    <a href="list.php" class="btn btn-light">&larr; Retour au catalogue</a>
</div>

<!-- Formation introuvable -->
<div class="mb-5 rounded-xl bg-red-100 px-4 py-3 text-red-800" role="alert">
    Cette formation n'existe pas.
</div>

<!-- Erreurs de validation -->
<div class="mb-5 rounded-xl bg-red-100 px-4 py-3 text-red-800" role="alert">
    <p>Veuillez corriger les erreurs suivantes :</p>
    <ul class="ml-5 mt-1 list-disc">
        <li>La durée doit être un entier strictement positif.</li>
    </ul>
</div>

<form method="post" action="edit.php?id=1" novalidate
      class="grid gap-4 rounded-xl bg-white p-4 shadow sm:grid-cols-2 sm:p-6">
    <input type="hidden" name="id" value="1">

    <div class="flex flex-col gap-1.5 sm:col-span-2">
        <label for="titre" class="label">Intitulé</label>
        <input type="text" id="titre" name="titre" value="PHP et MySQL avec PDO"
               maxlength="150" required class="input">
    </div>

    <div class="flex flex-col gap-1.5 sm:col-span-2">
        <label for="description" class="label">Description</label>
        <textarea id="description" name="description" rows="5" required
                  class="input resize-y">Apprendre à créer une application web avec PHP natif.</textarea>
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="categorie" class="label">Catégorie</label>
        <select id="categorie" name="categorie" required class="input">
            <option value="">-- Choisir --</option>
            <option selected>Développement Web</option>
            <option>Design</option>
            <option>Marketing Digital</option>
            <option>Data</option>
            <option>Management</option>
        </select>
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="formateur" class="label">Formateur</label>
        <input type="text" id="formateur" name="formateur" value="Sara Benali"
               maxlength="100" required class="input">
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="niveau" class="label">Niveau</label>
        <select id="niveau" name="niveau" required class="input">
            <option value="">-- Choisir --</option>
            <option>Débutant</option>
            <option selected>Intermédiaire</option>
            <option>Avancé</option>
        </select>
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="statut" class="label">Statut</label>
        <select id="statut" name="statut" required class="input">
            <option selected>Disponible</option>
            <option>Complet</option>
            <option>Annulé</option>
        </select>
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="duree" class="label">Durée (heures)</label>
        <input type="number" id="duree" name="duree" value="30" min="1" step="1" required class="input">
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="prix" class="label">Prix (DH)</label>
        <input type="number" id="prix" name="prix" value="1500" min="0" step="0.01" required class="input">
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="date_debut" class="label">Date de début</label>
        <input type="date" id="date_debut" name="date_debut" value="2027-01-12" required class="input">
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="places" class="label">Nombre de places</label>
        <input type="number" id="places" name="places" value="20" min="1" step="1" required class="input">
    </div>

    <div class="flex flex-col gap-1.5 sm:col-span-2">
        <label for="image" class="label">Image (URL)</label>
        <input type="url" id="image" name="image" value="https://via.placeholder.com/400x220"
               required class="input">
    </div>

    <div class="flex flex-wrap gap-2.5 sm:col-span-2">
        <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
        <a href="index.php" class="btn btn-light">Annuler</a>
    </div>
</form>

<?php
    include_once __DIR__ . "/../layouts/footer.php";
?>