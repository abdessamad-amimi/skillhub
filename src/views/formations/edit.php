<?php
include_once __DIR__ . "/../layouts/header.php";
/** @var array $formateurs */
/** @var array $categories */
/** @var array $errors */
/** @var array $old */
?>

<div class="mb-5 flex flex-col items-start justify-between gap-3 sm:flex-row sm:items-center">
    <h1 class="text-2xl font-bold">Modifier une formation</h1>
    <a href="index.php" class="btn btn-light">&larr; Retour au catalogue</a>
</div>

<?php if(count($errors) > 0) { ?>
<div class="mb-5 rounded-xl bg-red-100 px-4 py-3 text-red-800" role="alert">
    <p>Veuillez corriger les erreurs suivantes :</p>
    <ul class="ml-5 mt-1 list-disc">
        <?php foreach($errors as $e): ?>
        <li><?= $e ?></li>
        <?php endforeach; ?>
    </ul>
</div>
<?php } ?>

<form method="post" action="index.php?action=update&id=<?= htmlspecialchars($old['id']) ?>" novalidate
    class="grid gap-4 rounded-xl bg-white p-4 shadow sm:grid-cols-2 sm:p-6">

    <div class="flex flex-col gap-1.5 sm:col-span-2">
        <label for="titre" class="label">Intitulé</label>
        <input type="text" id="titre" name="titre" maxlength="150" required class="input" value="<?= $old['titre'] ?? '' ?>">
    </div>

    <div class="flex flex-col gap-1.5 sm:col-span-2">
        <label for="description" class="label">Description</label>
        <textarea id="description" name="description" rows="5" required class="input resize-y"><?= $old['description'] ?? '' ?></textarea>
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="categorie" class="label">Catégorie</label>
        <select id="categorie" name="categorie" required class="input">
            <?php foreach($categories as $c): ?>
            <option value="<?= htmlspecialchars($c->nom) ?>" <?= $c->nom === ($old['categorie'] ?? '') ? 'selected' : ''  ?>><?= $c->nom ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="formateur" class="label">Formateur</label>
        <select id="formateur" name="formateur" required class="input">
            <?php foreach($formateurs as $f): ?>
            <option value="<?= htmlspecialchars($f->nom) ?>" <?= $f->nom === ($old['formateur'] ?? '') ? 'selected' : ''  ?>><?= $f->nom ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="niveau" class="label">Niveau</label>
        <select id="niveau" name="niveau" required class="input">
            <option value="">-- Choisir --</option>
            <option value="Debutant" <?= ($old['niveau'] ?? '') === 'Debutant' ? 'selected' : '' ?>>Débutant</option>
            <option value="Intermediaire" <?= ($old['niveau'] ?? '') === 'Intermediaire' ? 'selected' : '' ?>>Intermédiaire</option>
            <option value="Avance"  <?= ($old['niveau'] ?? '') === 'Avance' ? 'selected' : '' ?>>Avancé</option>
        </select>
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="statut" class="label">Statut</label>
        <select id="statut" name="statut" required class="input">
            <option value="">-- Choisir --</option>
            <option value="Disponible" <?= ($old['statut'] ?? '') === 'Disponible' ? 'selected' : '' ?>>Disponible</option>
            <option value="Complet" <?= ($old['statut'] ?? '') === 'Complet' ? 'selected' : '' ?>>Complet</option>
            <option value="Annule" <?= ($old['statut'] ?? '') === 'Annule' ? 'selected' : '' ?>>Annulé</option>
        </select>
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="duree" class="label">Durée (heures)</label>
        <input type="number" id="duree" name="duree" min="1" step="1" required class="input" value="<?= (int)$old['duree'] ?? '' ?>">
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="prix" class="label">Prix (DH)</label>
        <input type="number" id="prix" name="prix" min="0" step="0.01" required class="input" value="<?= (int)$old['prix'] ?? '' ?>">
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="date_debut" class="label">Date de début</label>
        <input type="date" id="date_debut" name="date_debut" required class="input" value="<?= $old['date_debut'] ?? '' ?>">
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="places" class="label">Nombre de places</label>
        <input type="number" id="places" name="places" min="1" step="1" required class="input" value="<?= $old['places'] ?? '' ?>">
    </div>

    <div class="flex flex-col gap-1.5 sm:col-span-2">
        <label for="image" class="label">Image (URL)</label>
        <input type="url" id="image" name="image" placeholder="https://exemple.com/image.jpg" required class="input" value="<?= $old['image'] ?? '' ?>">
    </div>

    <div class="flex flex-wrap gap-2.5 sm:col-span-2">
        <button type="submit" class="btn btn-primary">Enregistrer</button>
        <a href="index.php" class="btn btn-light">Annuler</a>
    </div>
</form>

<?php
include_once __DIR__ . "/../layouts/footer.php";
?>