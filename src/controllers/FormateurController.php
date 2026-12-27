<?php

require_once __DIR__ . '/../models/Formateur.php';

class FormateurController
{
    private Formateur $formateur;

    public function __construct(PDO $pdo)
    {
        $this->formateur = new Formateur($pdo);
    }

    public function index()
    {
        $formateurs = $this->formateur->getAllFormateurs();

        $isAdded = $_SESSION['isAdded'] ?? false;
        unset($_SESSION['isAdded']);

        require __DIR__ . '/../views/formateurs/list.php';
    }

    public function create($errors = [], $old = [])
    {
        require __DIR__ . '/../views/formateurs/create.php';
    }

    // Retrieve submitted form data
    private function getFormData()
    {
        return [
            'nom' => filter_input(INPUT_POST, 'nom')
        ];
    }

    private function validateNom($nom)
    {
        $errors = [];

        if (!is_string($nom) || trim($nom) === '') {
            $errors[] = "Veuillez saisir le nom du formateur.";
        } elseif (mb_strlen(trim($nom)) < 3) {
            $errors[] = "Le nom doit contenir au moins 3 caractères.";
        }

        return $errors;
    }

    public function store()
    {
        $data = $this->getFormData();
        $errors = $this->validateNom($data['nom']);

        if (empty($errors)) {
            $this->formateur->addFormateur(trim($data['nom']));
            $_SESSION['isAdded'] = true;

            header("Location: index.php?page=formateurs");
            exit;
        }

        $old = [
            'nom' => $data['nom']
        ];

        $this->create($errors, $old);
    }

    public function edit($id, $errors = [], $old = [])
    {
        $formateur = $this->formateur->getFormateur($id);

        if (!$formateur) {
            http_response_code(404);
            exit("Formateur introuvable.");
        }

        if (empty($old)) {
            $old = [
                'id' => $formateur->id,
                'nom' => $formateur->nom
            ];
        }

        require __DIR__ . '/../views/formateurs/edit.php';
    }

    public function update($id)
    {
        $data = $this->getFormData();
        $errors = $this->validateNom($data['nom']);

        if (empty($errors)) {
            $this->formateur->editFormateur(
                $id,
                trim($data['nom'])
            );

            header("Location: index.php?page=formateurs");
            exit;
        }

        $old = [
            'id' => $id,
            'nom' => $data['nom']
        ];

        $this->edit($id, $errors, $old);
    }

    public function delete($id)
    {
        $this->formateur->deleteFormateur($id);

        header("Location: index.php?page=formateurs");
        exit;
    }
}