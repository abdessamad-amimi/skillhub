<?php
require_once __DIR__ . "/../config/db.php";

class Formateur {
    protected $pdo;

    public function __construct(PDO $pdo){
        $this->pdo = $pdo;
    }

    public function getAllFormateurs(){
        $stmt = $this->pdo->prepare("SELECT * FROM formateurs");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getFormateur(int $id){
        $stmt = $this->pdo->prepare("SELECT * FROM formateurs WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function getFormateurByName($name){
        $stmt = $this->pdo->prepare("SELECT * FROM formateurs WHERE nom = :nom");
        $stmt->execute(['nom' => $name]);
        return $stmt->fetch();
    }

    public function addFormateur(string $nom){
        $stmt = $this->pdo->prepare("INSERT INTO formateurs(nom) VALUES (:nom)");
        $stmt->execute(['nom' => $nom]);
    }

    public function editFormateur(int $id, string $nom){
        $stmt = $this->pdo->prepare("UPDATE formateurs SET nom = :nom WHERE id = :id");
        $stmt->execute(['nom' => $nom , 'id' => $id]);
    }

    public function deleteFormateur(int $id){
        $stmt = $this->pdo->prepare("DELETE FROM formateurs WHERE id = :id");
        $stmt->execute(['id' => $id]);
    }
}