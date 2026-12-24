<?php
include_once __DIR__ . "/../config/db.php";
include_once __DIR__ . "/../models/Formation.php";
require_once __DIR__ . '/../models/Formateur.php';
require_once __DIR__ . '/../models/Categorie.php';

require_once __DIR__ . '/../validators/FormationValidator.php';

$isAdded = false;
$error = false;

$errors = [];

class FormationController
{
    private $formation;

    public function __construct($pdo)
    {
        $this->formation = new Formation($pdo);
    }

    public function index()
    {
        $isAdded = false;
        $error = false;
        $formations = $this->formation->getAllFormations();
        require __DIR__ . "/../views/formations/list.php";
    }

    public function create($pdo)
    {
        $formateurs = (new Formateur($pdo))->getAllFormateurs();
        $categories = (new Categorie($pdo))->getAllCategories();
        $errors = [];
        require __DIR__ . "/../views/formations/create.php";
    }

    public function store() {
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            $intitule = filter_input(INPUT_POST , 'titre');
            $description = filter_input(INPUT_POST , 'description');
            $categorie = filter_input(INPUT_POST , 'categorie');
            $formateur = filter_input(INPUT_POST , 'formateur');
            $niveau = filter_input(INPUT_POST , 'niveau');
            $statut = filter_input(INPUT_POST , 'statut');
            $duree = filter_input(INPUT_POST , 'duree');
            $statut = filter_input(INPUT_POST , 'statut');
            $prix = filter_input(INPUT_POST , 'prix');
            $date_debut = filter_input(INPUT_POST , 'date_debut');
            $places = filter_input(INPUT_POST , 'places');
            $image = filter_input(INPUT_POST , 'image');

            $validators = new FormationValidator();

            if($validators->validateIntitule($intitule) !== true) $errors[] = $validators->validateIntitule($intitule);
            if($validators->validateDescription($description) !== true) $errors[] = $validators->validateDescription($description);
            if($validators->validateDuree($duree) !== true) $errors[] = $validators->validateDuree($duree);
            if($validators->validatePrice($prix) !== true) $errors[] = $validators->validatePrice($prix);
            if($validators->validatePlaces($places) !== true) $errors[] = $validators->validatePlaces($places);

            if($validators->validatorSelects($categorie, "Entrer une categorie valide") !== true) 
                $errors[] = $validators->validatorSelects($categorie, "Entrer une categorie valide");

            if($validators->validatorSelects($categorie, "Entrer une categorie valide") !== true) 
                $errors[] = $validators->validatorSelects($categorie, "Entrer une categorie valide");

            if($validators->validatorSelects($categorie, "Entrer une categorie valide") !== true) 
                $errors[] = $validators->validatorSelects($categorie, "Entrer une categorie valide");

            if($validators->validatorSelects($categorie, "Entrer une categorie valide") !== true) 
                $errors[] = $validators->validatorSelects($categorie, "Entrer une categorie valide");
            
            if($validators->validateIntitule($intitule) !== true) $errors[] = $validators->validateIntitule($intitule);
            if($validators->validateIntitule($intitule) !== true) $errors[] = $validators->validateIntitule($intitule);
            if($validators->validateIntitule($intitule) !== true) $errors[] = $validators->validateIntitule($intitule);

        }
    }
}
