<?php
include_once __DIR__ . "/../config/db.php";
include_once __DIR__ . "/../models/Formation.php";
require_once __DIR__ . '/../models/Formateur.php';
require_once __DIR__ . '/../models/Categorie.php';

require_once __DIR__ . '/../validators/FormationValidator.php';

class FormationController
{
    private $formation;
    private $categorie;
    private $formateur;

    public function __construct($pdo)
    {
        $this->formation = new Formation($pdo);
        $this->categorie = new Categorie($pdo);
        $this->formateur = new Formateur($pdo);
    }

    public function index($isAdded = false, $error = false)
    {
        $formations = $this->formation->getAllFormations();
        require __DIR__ . "/../views/formations/list.php";
    }

    public function create($pdo, $errors = [], $old = [])
    {
        $formateurs = (new Formateur($pdo))->getAllFormateurs();
        $categories = (new Categorie($pdo))->getAllCategories();

        require __DIR__ . "/../views/formations/create.php";
    }

    private function validateField($callback, &$errors)
    {
        try {
            $callback();
        } catch (Exception $e) {
            $errors[] = $e->getMessage();
        }
    }

    private function getFormData()
    {
        return [
            'intitule' => filter_input(INPUT_POST, 'titre'),
            'description' => filter_input(INPUT_POST, 'description'),
            'categorie' => filter_input(INPUT_POST, 'categorie'),
            'formateur' => filter_input(INPUT_POST, 'formateur'),
            'niveau' => filter_input(INPUT_POST, 'niveau'),
            'statut' => filter_input(INPUT_POST, 'statut'),
            'duree' => filter_input(INPUT_POST, 'duree'),
            'prix' => filter_input(INPUT_POST, 'prix'),
            'date_debut' => filter_input(INPUT_POST, 'date_debut'),
            'places' => filter_input(INPUT_POST, 'places'),
            'image' => filter_input(INPUT_POST, 'image')
        ];
    }

    private function validateFormation($data)
    {
        $errors = [];
        $validators = new FormationValidator();
        $this->validateField(fn() => $validators->validateIntitule($data['intitule']), $errors);
        $this->validateField(fn() => $validators->validateDescription($data['description']), $errors);
        $this->validateField(fn() => $validators->validateDuree($data['duree']), $errors);
        $this->validateField(fn() => $validators->validatePrice($data['prix']), $errors);
        $this->validateField(fn() => $validators->validatePlaces($data['places']), $errors);

        $this->validateField(fn() => $validators->validatorSelects($data['statut'], "Selectionner un statut"), $errors);

        $this->validateField(fn() => $validators->validatorSelects($data['niveau'], "Selectionner un niveau"), $errors);

        $this->validateField(fn() => $validators->validateUrlImage($data['image']), $errors);
        $this->validateField(fn() => $validators->validateDate($data['date_debut']), $errors);

        return $errors;
    }

    public function store($pdo)
    {
        $data = $this->getFormData();

        $errors = $this->validateFormation($data);

        if (empty($errors)) {
            $categorie_id = $this->categorie->getCategorieByName($data['categorie'])->id;
            $formateur_id = $this->formateur->getFormateurByName($data['formateur'])->id;
            $this->formation->addFormation(
                $data['intitule'],
                $data['description'],
                $data['categorie_id'],
                $data['formateur_id'],
                $data['niveau'],
                $data['duree'],
                $data['prix'],
                $data['date_debut'],
                $data['places'],
                $data['image'],
                $data['statut']
            );
            header("Location: index.php");
            exit;
        } else {
            $old = [
                'titre' => $data['intitule'],
                'description' => $data['description'],
                'categorie' => $data['categorie'],
                'formateur' => $data['formateur'],
                'niveau' => $data['niveau'],
                'statut' => $data['statut'],
                'duree' => $data['duree'],
                'prix' => $data['prix'],
                'date_debut' => $data['date_debut'],
                'places' => $data['places'],
                'image' => $data['image']
            ];
            $this->create($pdo, $errors, $old);
        }
    }

    public function edit($pdo, $id)
    {

    }
}
