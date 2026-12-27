<?php

require_once __DIR__ . '/../models/Categorie.php';

class CategorieController
{
    private Categorie $categorie;

    public function __construct(PDO $pdo)
    {
        $this->categorie = new Categorie($pdo);
    }

    public function index()
    {
        $categories = $this->categorie->getAllCategories();

        $isAdded = $_SESSION['isAdded'] ?? false;
        unset($_SESSION['isAdded']);

        require __DIR__ . '/../views/categorie/list.php';
    }

    public function create($errors = [], $old = [])
    {
        require __DIR__ . '/../views/categorie/create.php';
    }

    private function validateNom($nom)
    {
        $errors = [];

        if (!is_string($nom) || trim($nom) === '') {
            $errors[] = "Veuillez saisir le nom de la catégorie.";
        } elseif (mb_strlen(trim($nom)) < 3) {
            $errors[] = "Le nom doit contenir au moins 3 caractères.";
        }

        return $errors;
    }

    private function getFormData()
    {
        return [
            'nom' => filter_input(INPUT_POST, 'nom')
        ];
    }

    public function store()
    {
        $data = $this->getFormData();

        $errors = $this->validateNom($data['nom']);

        if (empty($errors)) {
            $this->categorie->addCategorie(trim($data['nom']));
            $_SESSION['isAdded'] = true;

            header("Location: index.php?page=categories");
            exit;
        } else {
            $old = [
                'nom' => $data['nom']
            ];

            $this->create($errors, $old);
        }
    }

    public function edit($id, $errors = [], $old = [])
    {
        $categorie = $this->categorie->getCategorie($id);

        if (!$categorie) {
            http_response_code(404);
            exit("Catégorie introuvable.");
        }

        if (empty($old)) {
            $old = [
                'id' => $categorie->id,
                'nom' => $categorie->nom
            ];
        }

        require __DIR__ . '/../views/categorie/edit.php';
    }

    public function update($id)
    {
        $data = $this->getFormData();

        $errors = $this->validateNom($data['nom']);

        if (empty($errors)) {
            $this->categorie->editCategorie(
                $id,
                trim($data['nom'])
            );

            header("Location: index.php?page=categories");
            exit;
        } else {
            $old = [
                'id' => $id,
                'nom' => $data['nom']
            ];

            $this->edit($id, $errors, $old);
        }
    }

    public function delete($id)
    {
        $this->categorie->deleteCategorie($id);

        header("Location: index.php?page=categories");
        exit;
    }
}
