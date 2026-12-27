<?php
include_once __DIR__ . "/../models/Formation.php";
require_once __DIR__ . '/../models/Formateur.php';
require_once __DIR__ . '/../models/Categorie.php';

require_once __DIR__ . '/../validators/FormationValidator.php';

class FormationController
{
    private Formation $formation;
    private Categorie $categorie;
    private Formateur $formateur;

    public function __construct(PDO $pdo)
    {
        $this->formation = new Formation($pdo);
        $this->categorie = new Categorie($pdo);
        $this->formateur = new Formateur($pdo);
    }

    public function index()
    {
        $formations = $this->formation->getAllFormations();
        $isAdded = $_SESSION['isAdded'] ?? false;
        unset($_SESSION['isAdded']);

        $totalFormations = $this->stats($formations)['totalFormations'];
        $totalPlaces = $this->stats($formations)['totalPlaces'];
        $formationsDisponibles = $this->stats($formations)['formationsDisponibles'];
        $prixMoyen = $this->stats($formations)['prixMoyen'];
        require __DIR__ . "/../views/formations/list.php";
    }

    private function stats($formations)
    {
        $totalFormations = count($formations);
        $totalPlaces = array_reduce($formations, fn($acc, $value) => $acc += $value->nombre_places, 0);
        $formationsDisponibles = count(array_filter($formations, fn($row) => $row->statut === "Disponible"));
        $prixMoyen = $totalFormations > 0
            ? array_reduce($formations, fn($acc, $value) => $acc + $value->prix, 0) / $totalFormations
            : 0;
        return [
            'totalFormations' => $totalFormations,
            'totalPlaces' => $totalPlaces,
            'formationsDisponibles' => $formationsDisponibles,
            'prixMoyen' => $prixMoyen
        ];
    }

    public function create($errors = [], $old = [])
    {
        $formateurs = $this->formateur->getAllFormateurs();
        $categories = $this->categorie->getAllCategories();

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

    private function getFormData($formation = null)
    {
        return [
            'id' => $formation->id ?? null,
            'intitule' => $formation->intitule ?? filter_input(INPUT_POST, 'titre'),
            'description' => $formation->description ?? filter_input(INPUT_POST, 'description'),
            'categorie' => $formation->categorie_id ?? filter_input(INPUT_POST, 'categorie'),
            'formateur' => $formation->formateur_id ?? filter_input(INPUT_POST, 'formateur'),
            'niveau' => $formation->niveau ?? filter_input(INPUT_POST, 'niveau'),
            'statut' => $formation->statut ?? filter_input(INPUT_POST, 'statut'),
            'duree' => $formation->duree ?? filter_input(INPUT_POST, 'duree'),
            'prix' => $formation->prix ?? filter_input(INPUT_POST, 'prix'),
            'date_debut' => $formation->date_debut ?? filter_input(INPUT_POST, 'date_debut'),
            'places' => $formation->nombre_places ?? filter_input(INPUT_POST, 'places'),
            'image' => $formation->image ?? filter_input(INPUT_POST, 'image')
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

    public function store()
    {
        $data = $this->getFormData();

        $errors = $this->validateFormation($data);

        if (empty($errors)) {
            $categorie_id = $this->categorie->getCategorieByName($data['categorie'])->id;
            $formateur_id = $this->formateur->getFormateurByName($data['formateur'])->id;
            $this->formation->addFormation(
                $data['intitule'],
                $data['description'],
                $categorie_id,
                $formateur_id,
                $data['niveau'],
                $data['duree'],
                $data['prix'],
                $data['date_debut'],
                $data['places'],
                $data['image'],
                $data['statut']
            );
            $_SESSION['isAdded'] = true;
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
            $this->create($errors, $old);
        }
    }

    public function edit($id, $errors = [])
    {
        $formateurs = $this->formateur->getAllFormateurs();
        $categories = $this->categorie->getAllCategories();
        $formation = $this->formation->getFormation($id);
        $data = $this->getFormData($formation);
        $old = [
            'id' => $data['id'],
            'titre' => $data['intitule'],
            'description' => $data['description'],
            'categorie' => $this->categorie->getCategorie($data['categorie'])->nom ?? $data['categorie'],
            'formateur' => $this->formateur->getFormateur($data['formateur'])->nom ?? $data['formateur'],
            'niveau' => $data['niveau'],
            'statut' => $data['statut'],
            'duree' => $data['duree'],
            'prix' => $data['prix'],
            'date_debut' => $data['date_debut'],
            'places' => $data['places'],
            'image' => $data['image']
        ];

        require __DIR__ . "/../views/formations/edit.php";
    }

    public function update($id)
    {
        $data = $this->getFormData();
        $errors = $this->validateFormation($data);
        if (empty($errors)) {
            $categorie_id = $this->categorie->getCategorieByName($data['categorie'])->id;
            $formateur_id = $this->formateur->getFormateurByName($data['formateur'])->id;
            $this->formation->editFormation(
                $id,
                $data['intitule'],
                $data['description'],
                $categorie_id,
                $formateur_id,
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
            $this->edit($id, $errors);
        }
    }

    public function delete($id)
    {
        $this->formation->deleteFormation($id);
        header("Location: index.php");
        exit;
    }
}
