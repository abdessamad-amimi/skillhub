<?php
require_once __DIR__ . "/../config/db.php";

class Formation {
    private $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function getFormation($id) {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM formations WHERE id = :id"
        );
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function getAllFormations() {
        $stmt = $this->pdo->prepare("SELECT fn.*, c.nom AS categorie_name, f.nom AS formateur_name FROM formations fn 
            JOIN categories c ON c.id = fn.categorie_id
            JOIN formateurs f ON f.id = fn.formateur_id");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function addFormation(
        $intitule,
        $description,
        $categorie_id,
        $formateur_id,
        $niveau,
        $duree,
        $prix,
        $date_debut,
        $nombre_places,
        $image,
        $statut
    ) {
        $stmt = $this->pdo->prepare("
            INSERT INTO formations (
                intitule,
                description,
                categorie_id,
                formateur_id,
                niveau,
                duree,
                prix,
                date_debut,
                nombre_places,
                image,
                statut
            ) VALUES (
                :intitule,
                :description,
                :categorie_id,
                :formateur_id,
                :niveau,
                :duree,
                :prix,
                :date_debut,
                :nombre_places,
                :image,
                :statut
            )
        ");

        $stmt->execute([
            'intitule' => $intitule,
            'description' => $description,
            'categorie_id' => $categorie_id,
            'formateur_id' => $formateur_id,
            'niveau' => $niveau,
            'duree' => $duree,
            'prix' => $prix,
            'date_debut' => $date_debut,
            'nombre_places' => $nombre_places,
            'image' => $image,
            'statut' => $statut
        ]);
    }

    public function editFormation(
        $id,
        $intitule,
        $description,
        $categorie_id,
        $formateur_id,
        $niveau,
        $duree,
        $prix,
        $date_debut,
        $nombre_places,
        $image,
        $statut
    ) {
        $stmt = $this->pdo->prepare("
            UPDATE formations SET
                intitule = :intitule,
                description = :description,
                categorie_id = :categorie_id,
                formateur_id = :formateur_id,
                niveau = :niveau,
                duree = :duree,
                prix = :prix,
                date_debut = :date_debut,
                nombre_places = :nombre_places,
                image = :image,
                statut = :statut
            WHERE id = :id
        ");

        $stmt->execute([
            'id' => $id,
            'intitule' => $intitule,
            'description' => $description,
            'categorie_id' => $categorie_id,
            'formateur_id' => $formateur_id,
            'niveau' => $niveau,
            'duree' => $duree,
            'prix' => $prix,
            'date_debut' => $date_debut,
            'nombre_places' => $nombre_places,
            'image' => $image,
            'statut' => $statut
        ]);
    }

    public function deleteFormation($id) {
        $stmt = $this->pdo->prepare(
            "DELETE FROM formations WHERE id = :id"
        );
        $stmt->execute(['id' => $id]);
    }
}
