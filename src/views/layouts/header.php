<?php
/** @var string $about */
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SkillHub - Catalogue de formations</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style type="text/tailwindcss">
        @layer components {
            .btn {
                @apply inline-block rounded-lg px-4 py-2 text-center font-semibold transition
                       focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-500;
            }
            .btn-primary { @apply bg-indigo-600 text-white hover:bg-indigo-800; }
            .btn-light   { @apply bg-gray-200 text-gray-800 hover:bg-gray-300; }
            .btn-danger  { @apply bg-red-100 text-red-800 hover:bg-red-200; }
            .label { @apply text-sm font-semibold text-gray-800; }
            .input {
                @apply w-full rounded-lg border border-gray-300 bg-white px-3 py-2
                       focus:border-indigo-600 focus:outline focus:outline-2 focus:outline-indigo-600/40;
            }
            .badge { @apply inline-block rounded-full px-2.5 py-0.5 text-xs font-semibold; }
        }
    </style>
</head>
<body class="flex min-h-screen flex-col bg-gray-100 text-gray-800">
    <a href="#contenu"
       class="sr-only focus:not-sr-only focus:absolute focus:left-2 focus:top-2 focus:z-10 focus:rounded focus:bg-indigo-600 focus:px-3 focus:py-2 focus:text-white">
        Aller au contenu
    </a>

    <header class="border-b border-gray-300 bg-white">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-3 px-4 py-3">
            <a href="index.php" class="text-2xl font-extrabold text-gray-800">
                Skill<span class="text-indigo-600">Hub</span>
            </a>
            <nav aria-label="Navigation principale" class="flex items-center gap-4">
                <a href="index.php" class="font-medium hover:text-indigo-600">Catalogue</a>
                <a href="index.php?page=formateurs" class="font-medium hover:text-indigo-600">Formateurs</a>
                <a href="index.php?page=categories" class="font-medium hover:text-indigo-600">Categorie</a>
            </nav>
        </div>
    </header>

    <main id="contenu" class="mx-auto w-full max-w-6xl flex-1 px-4 pb-10 pt-6">