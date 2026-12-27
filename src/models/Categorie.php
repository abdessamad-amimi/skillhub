<?php
require_once __DIR__ . "/../config/db.php";

class Categorie {
    private $pdo;

    public function __construct(PDO $pdo){
        $this->pdo = $pdo;
    }

    public function getAllCategories(){
        $stmt = $this->pdo->prepare("SELECT * FROM categories");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getCategorie(int $id){
        $stmt = $this->pdo->prepare("SELECT * FROM categories WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function getCategorieByName($name){
        $stmt = $this->pdo->prepare("SELECT * FROM categories WHERE nom = :nom");
        $stmt->execute(['nom' => $name]);
        return $stmt->fetch();
    }

    public function addCategorie($nom){
        $stmt = $this->pdo->prepare("INSERT INTO categories(nom) VALUES (:nom)");
        $stmt->execute(['nom' => $nom]);
    }

    public function editCategorie($id, $nom){
        $stmt = $this->pdo->prepare("UPDATE categories SET nom = :nom WHERE id = :id");
        $stmt->execute(['nom' => $nom , 'id' => $id]);
    }

    public function deleteCategorie($id){
        $stmt = $this->pdo->prepare("DELETE FROM categories WHERE id = :id");
        $stmt->execute(['id' => $id]);
    }
}